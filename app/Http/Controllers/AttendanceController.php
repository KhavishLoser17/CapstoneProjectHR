<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function __construct()
    {
        date_default_timezone_set('Asia/Manila');
    }

    /**
     * Display the QR scanner page
     */
    public function index()
    {
        try {
            $today = Carbon::now('Asia/Manila')->format('Y-m-d');
            $attendances = Attendance::where('attendance_date', $today)
                ->orderBy('check_in_time')
                ->get();

            $stats = $this->calculateStats($today);

            return view('attendance.index', compact('attendances', 'stats', 'today'));
        } catch (\Exception $e) {
            Log::error('Attendance index error: ' . $e->getMessage());
            $attendances = collect([]);
            $stats = ['total' => 0, 'on_time' => 0, 'late' => 0, 'early' => 0, 'checked_out' => 0];
            $today = Carbon::now('Asia/Manila')->format('Y-m-d');

            return view('attendance.index', compact('attendances', 'stats', 'today'));
        }
    }

    /**
     * Generate QR code for attendance
     */
    public function generateQR(Request $request)
    {
        $date = $request->get('date', Carbon::now('Asia/Manila')->format('Y-m-d'));
        $attendanceUrl = route('attendance.scan', ['date' => $date]);
        $qrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($attendanceUrl);

        return view('attendance.qr-generator', compact('qrCodeUrl', 'date', 'attendanceUrl'));
    }

    /**
     * Display scan form with automatic user detection
     */
    public function showScanForm(Request $request)
    {
        $date = $request->get('date', Carbon::now('Asia/Manila')->format('Y-m-d'));
        $currentTime = Carbon::now('Asia/Manila');

        // Initialize variables
        $employeeData = null;
        $hasTimeIn = false;
        $hasTimeOut = false;
        $attendance = null;
        $actionType = 'time_in';
        $isLoggedIn = false;

        // Get logged-in user's data automatically
        if (Auth::check()) {
            $user = Auth::user();
            $isLoggedIn = true;

            // Create employee ID from user ID if not present
            $employeeId = $user->id; // or use a specific employee_id field if available

            $employeeData = [
                'name' => $user->full_name, // Uses the accessor from User model
                'employee_id' => $employeeId,
                'department' => $user->department,
                'email' => $user->email
            ];

            // Check existing attendance for today
            $attendance = Attendance::where('employee_id', $employeeId)
                ->where('attendance_date', $date)
                ->first();

            $hasTimeIn = $attendance && $attendance->check_in_time;
            $hasTimeOut = $attendance && $attendance->check_out_time;

            // Determine action type
            if ($hasTimeIn && !$hasTimeOut) {
                $actionType = 'time_out';
            } elseif ($hasTimeIn && $hasTimeOut) {
                $actionType = 'completed';
            }
        }

        return view('attendance.scan', compact(
            'date',
            'currentTime',
            'employeeData',
            'hasTimeIn',
            'hasTimeOut',
            'attendance',
            'actionType',
            'isLoggedIn'
        ));
    }

    /**
     * Process attendance scan with enhanced functionality
     */
    public function processScan(Request $request)
    {
        DB::beginTransaction();

        try {
            // Enhanced validation
            $validationRules = [
                'attendance_date' => 'required|date',
                'notes' => 'nullable|string|max:1000',
                'action_type' => 'required|in:time_in,time_out'
            ];

            // Add validation for non-logged-in users
            if (!Auth::check()) {
                $validationRules = array_merge($validationRules, [
                    'employee_name' => 'required|string|max:255|min:2',
                    'employee_id' => 'required|string|max:255|min:1',
                    'department' => 'nullable|string|max:255',
                    'selfie_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120'
                ]);
            } else {
                $validationRules['selfie_image'] = 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120';
            }

            $request->validate($validationRules);

            $attendanceDate = $request->attendance_date;
            $actionType = $request->action_type;
            $currentTime = Carbon::now('Asia/Manila');

            // Get employee data
            if (Auth::check()) {
                $user = Auth::user();
                $employeeId = $user->id;
                $employeeName = $user->full_name;
                $department = $user->department;
            } else {
                $employeeId = strtolower(trim($request->employee_id));
                $employeeName = ucwords(strtolower($request->employee_name));
                $department = $request->department;
            }

            // Check existing attendance record
            $attendance = Attendance::where('employee_id', $employeeId)
                ->where('attendance_date', $attendanceDate)
                ->first();

            // Handle Time Out
            if ($actionType === 'time_out') {
                if (!$attendance || !$attendance->check_in_time) {
                    DB::rollBack();
                    return $this->respondWithError('Cannot time out without timing in first!');
                }

                if ($attendance->check_out_time) {
                    DB::rollBack();
                    return $this->respondWithError('Time out already recorded for today!');
                }

                $this->processTimeOut($attendance, $currentTime, $request);
                DB::commit();

                return $this->respondWithSuccess(
                    "Time out recorded successfully at " . $currentTime->format('h:i:s A') .
                    ". Total working hours: " . round($attendance->working_hours, 2) . " hours."
                );
            }

            // Handle Time In
            if ($attendance && $attendance->check_in_time) {
                DB::rollBack();
                return $this->respondWithError('Time in already recorded for today!');
            }

            $this->processTimeIn($employeeId, $employeeName, $department, $attendanceDate, $currentTime, $request);
            DB::commit();

            $newAttendance = Attendance::where('employee_id', $employeeId)
                ->where('attendance_date', $attendanceDate)
                ->first();

            $statusMessages = [
                'on_time' => 'You are on time!',
                'late' => 'You are late.',
                'early' => 'You are early.'
            ];

            $message = "Time in recorded successfully at " . $currentTime->format('h:i:s A') . ". " .
                      ($statusMessages[$newAttendance->status] ?? '');

            return $this->respondWithSuccess($message);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Attendance processing error: ' . $e->getMessage() . ' | Data: ' . json_encode($request->all()));
            return $this->respondWithError('Failed to process attendance. Please try again.');
        }
    }

    /**
     * Process time out functionality
     */
    private function processTimeOut($attendance, $currentTime, $request)
    {
        $checkOutTime = $currentTime->format('H:i:s');

        // Calculate working hours
        $checkIn = Carbon::parse($attendance->check_in_time);
        $checkOut = Carbon::parse($checkOutTime);

        // Calculate total minutes and convert to hours with proper decimal
        $totalMinutes = $checkOut->diffInMinutes($checkIn);
        $workingHours = round($totalMinutes / 60, 2);

        $attendance->update([
            'check_out_time' => $checkOutTime,
            'working_hours' => $workingHours,
            'notes' => $request->notes ? $attendance->notes . ' | Time Out: ' . $request->notes : $attendance->notes
        ]);

        // Handle optional selfie for time out
        $this->handleFileUpload($request, $attendance, 'time_out');
    }

    /**
     * Process time in functionality
     */
    private function processTimeIn($employeeId, $employeeName, $department, $attendanceDate, $currentTime, $request)
    {
        $checkInTime = $currentTime->format('H:i:s');

        $attendance = Attendance::create([
            'employee_name' => $employeeName,
            'employee_id' => $employeeId,
            'department' => $department,
            'attendance_date' => $attendanceDate,
            'check_in_time' => $checkInTime,
            'expected_time' => '08:00:00',
            'expected_check_out_time' => '17:00:00',
            'status' => $this->determineStatus($checkInTime),
            'notes' => $request->notes,
            'working_hours' => 0.00
        ]);

        // Handle file upload
        $this->handleFileUpload($request, $attendance, 'time_in');

        return $attendance;
    }

    /**
     * Handle file upload for selfies
     */
    private function handleFileUpload($request, $attendance, $type = 'time_in')
    {
        if ($request->hasFile('selfie_image') && $request->file('selfie_image')->isValid()) {
            try {
                $file = $request->file('selfie_image');
                $filename = 'selfie_' . $attendance->employee_id . '_' . $attendance->attendance_date . '_' . $type . '_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('selfies', $filename, 'public');

                // Update the appropriate field based on type
                if ($type === 'time_out') {
                    $attendance->update(['selfie_path_out' => $path]);
                } else {
                    $attendance->update(['selfie_path' => $path]);
                }
            } catch (\Exception $e) {
                Log::error('File upload error: ' . $e->getMessage());
                // Continue without selfie - don't fail the entire process
            }
        }
    }

    /**
     * Quick attendance action for logged-in users
     */
    public function quickAttendance(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Authentication required.']);
        }

        try {
            $user = Auth::user();
            $date = Carbon::now('Asia/Manila')->format('Y-m-d');
            $currentTime = Carbon::now('Asia/Manila');

            $attendance = Attendance::where('employee_id', $user->id)
                ->where('attendance_date', $date)
                ->first();

            $actionType = (!$attendance || !$attendance->check_in_time) ? 'time_in' : 'time_out';

            // Create a mock request for processing
            $mockRequest = new Request([
                'attendance_date' => $date,
                'action_type' => $actionType,
                'notes' => $request->input('notes', '')
            ]);

            return $this->processScan($mockRequest);

        } catch (\Exception $e) {
            Log::error('Quick attendance error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to process attendance.']);
        }
    }

    /**
     * Display attendance records
     */
    public function records(Request $request)
    {
        try {
            $date = $request->get('date', Carbon::now('Asia/Manila')->format('Y-m-d'));
            $attendances = Attendance::where('attendance_date', $date)
                ->orderBy('check_in_time')
                ->get();

            $stats = $this->calculateStats($date);

            return view('attendance.records', compact('attendances', 'stats', 'date'));
        } catch (\Exception $e) {
            Log::error('Records error: ' . $e->getMessage());
            $attendances = collect([]);
            $stats = ['total' => 0, 'on_time' => 0, 'late' => 0, 'early' => 0, 'checked_out' => 0];
            $date = $request->get('date', Carbon::now('Asia/Manila')->format('Y-m-d'));

            return view('attendance.records', compact('attendances', 'stats', 'date'));
        }
    }

    /**
     * Determine attendance status based on time
     */
    private function determineStatus($checkInTime, $expectedTime = '08:00:00')
    {
        try {
            $checkIn = Carbon::createFromFormat('H:i:s', $checkInTime);
            $expected = Carbon::createFromFormat('H:i:s', $expectedTime);

            $lateThreshold = $expected->copy()->addMinutes(15); // 8:15 AM
            $earlyThreshold = $expected->copy()->subMinutes(30); // 7:30 AM

            if ($checkIn->greaterThan($lateThreshold)) {
                return 'late';
            } elseif ($checkIn->lessThan($earlyThreshold)) {
                return 'early';
            } else {
                return 'on_time';
            }
        } catch (\Exception $e) {
            Log::error('Status determination error: ' . $e->getMessage());
            return 'on_time';
        }
    }

    /**
     * Calculate comprehensive statistics
     */
    private function calculateStats($date)
    {
        try {
            $attendances = Attendance::where('attendance_date', $date)->get();

            $stats = [
                'total' => $attendances->count(),
                'on_time' => $attendances->where('status', 'on_time')->count(),
                'late' => $attendances->where('status', 'late')->count(),
                'early' => $attendances->where('status', 'early')->count(),
                'checked_out' => $attendances->whereNotNull('check_out_time')->count(),
                'still_in' => $attendances->whereNotNull('check_in_time')->whereNull('check_out_time')->count(),
                'total_hours' => round($attendances->sum('working_hours'), 2),
                'avg_hours' => $attendances->where('working_hours', '>', 0)->count() > 0 ?
                               round($attendances->where('working_hours', '>', 0)->avg('working_hours'), 2) : 0
            ];

            return $stats;
        } catch (\Exception $e) {
            Log::error('Stats calculation error: ' . $e->getMessage());
            return [
                'total' => 0,
                'on_time' => 0,
                'late' => 0,
                'early' => 0,
                'checked_out' => 0,
                'still_in' => 0,
                'total_hours' => 0,
                'avg_hours' => 0
            ];
        }
    }

    /**
     * Helper method for error responses
     */
    private function respondWithError($message)
    {
        return back()->with('error', $message)->withInput();
    }

    /**
     * Helper method for success responses
     */
    private function respondWithSuccess($message)
    {
        return back()->with('success', $message);
    }

    /**
     * Get user's attendance summary
     */
    public function getUserSummary(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Authentication required'], 401);
        }

        $user = Auth::user();
        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);

        $attendances = Attendance::where('employee_id', $user->id)
            ->whereMonth('attendance_date', $month)
            ->whereYear('attendance_date', $year)
            ->get();

        $summary = [
            'total_days' => $attendances->count(),
            'on_time' => $attendances->where('status', 'on_time')->count(),
            'late' => $attendances->where('status', 'late')->count(),
            'early' => $attendances->where('status', 'early')->count(),
            'total_hours' => round($attendances->sum('working_hours'), 2),
            'avg_hours' => $attendances->count() > 0 ? round($attendances->avg('working_hours'), 2) : 0
        ];

        return response()->json(['summary' => $summary, 'attendances' => $attendances]);
    }
}
