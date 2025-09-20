<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class ScheduleController extends Controller
{
    /**
     * Display the schedule page.
     */
    public function schedule()
    {
        return view('shift.schedule');
    }

    /**
     * Get calendar data for a specific month.
     */
    public function getCalendarData(Request $request): JsonResponse
    {
        $year = $request->get('year', date('Y'));
        $month = $request->get('month', date('n'));
        $department = $request->get('department', 'all');

        // Get shifts for the month
        $shiftsQuery = Shift::with('user')
            ->forMonth($year, $month)
            ->orderBy('shift_date')
            ->orderBy('start_time');

        // Filter by department if specified
        if ($department !== 'all') {
            $shiftsQuery->whereHas('user', function ($query) use ($department) {
                $query->where('department', $department);
            });
        }

        $shifts = $shiftsQuery->get()->map(function ($shift) {
            return [
                'id' => $shift->id,
                'employeeId' => $shift->user_id,
                'employeeName' => $shift->user->full_name,
                'date' => $shift->shift_date->format('Y-m-d'),
                'type' => $shift->shift_type,
                'start' => $shift->start_time->format('H:i'),
                'end' => $shift->end_time->format('H:i'),
                'status' => $shift->status,
                'department' => $shift->user->department,
            ];
        });

        // Get employees for the employee select
        $employeesQuery = User::active()->orderBy('first_name');

        if ($department !== 'all') {
            $employeesQuery->inDepartment($department);
        }

        $employees = $employeesQuery->get()->map(function ($user) {
            return [
                'id' => $user->id,
                'name' => $user->full_name,
                'position' => $user->position,
                'department' => $user->department,
                'email' => $user->email,
            ];
        });

        return response()->json([
            'shifts' => $shifts,
            'employees' => $employees,
            'stats' => $this->getStats($year, $month, $department),
        ]);
    }

    /**
     * Store a new shift.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'shift_date' => 'required|date|after_or_equal:today',
            'shift_type' => 'required|in:morning,afternoon,evening,night',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
            'notes' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Check for conflicting shifts
        $conflictingShift = Shift::where('user_id', $request->user_id)
            ->where('shift_date', $request->shift_date)
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                      ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                      ->orWhere(function ($q) use ($request) {
                          $q->where('start_time', '<=', $request->start_time)
                            ->where('end_time', '>=', $request->end_time);
                      });
            })
            ->first();

        if ($conflictingShift) {
            return response()->json([
                'success' => false,
                'message' => 'Employee already has a conflicting shift at this time.'
            ], 422);
        }

        try {
            $shift = Shift::create([
                'user_id' => $request->user_id,
                'shift_date' => $request->shift_date,
                'shift_type' => $request->shift_type,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'notes' => $request->notes,
                'status' => 'scheduled',
            ]);

            $shift->load('user');

            return response()->json([
                'success' => true,
                'message' => 'Shift created successfully.',
                'shift' => [
                    'id' => $shift->id,
                    'employeeId' => $shift->user_id,
                    'employeeName' => $shift->user->full_name,
                    'date' => $shift->shift_date->format('Y-m-d'),
                    'type' => $shift->shift_type,
                    'start' => $shift->start_time->format('H:i'),
                    'end' => $shift->end_time->format('H:i'),
                    'status' => $shift->status,
                    'department' => $shift->user->department,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create shift. Please try again.'
            ], 500);
        }
    }

    /**
     * Update the specified shift.
     */
    public function update(Request $request, Shift $shift): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'shift_date' => 'required|date',
            'shift_type' => 'required|in:morning,afternoon,evening,night',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
            'notes' => 'nullable|string|max:500',
            'status' => 'nullable|in:scheduled,completed,missed,cancelled',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Check for conflicting shifts (excluding current shift)
        $conflictingShift = Shift::where('user_id', $request->user_id)
            ->where('shift_date', $request->shift_date)
            ->where('id', '!=', $shift->id)
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                      ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                      ->orWhere(function ($q) use ($request) {
                          $q->where('start_time', '<=', $request->start_time)
                            ->where('end_time', '>=', $request->end_time);
                      });
            })
            ->first();

        if ($conflictingShift) {
            return response()->json([
                'success' => false,
                'message' => 'Employee already has a conflicting shift at this time.'
            ], 422);
        }

        try {
            $shift->update([
                'user_id' => $request->user_id,
                'shift_date' => $request->shift_date,
                'shift_type' => $request->shift_type,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'notes' => $request->notes,
                'status' => $request->status ?? $shift->status,
            ]);

            $shift->load('user');

            return response()->json([
                'success' => true,
                'message' => 'Shift updated successfully.',
                'shift' => [
                    'id' => $shift->id,
                    'employeeId' => $shift->user_id,
                    'employeeName' => $shift->user->full_name,
                    'date' => $shift->shift_date->format('Y-m-d'),
                    'type' => $shift->shift_type,
                    'start' => $shift->start_time->format('H:i'),
                    'end' => $shift->end_time->format('H:i'),
                    'status' => $shift->status,
                    'department' => $shift->user->department,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update shift. Please try again.'
            ], 500);
        }
    }

    /**
     * Remove the specified shift.
     */
    public function destroy(Shift $shift): JsonResponse
    {
        try {
            $shift->delete();

            return response()->json([
                'success' => true,
                'message' => 'Shift deleted successfully.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete shift. Please try again.'
            ], 500);
        }
    }

    /**
     * Get shift details.
     */
    public function show(Shift $shift): JsonResponse
    {
        $shift->load('user');

        return response()->json([
            'success' => true,
            'shift' => [
                'id' => $shift->id,
                'employeeId' => $shift->user_id,
                'employeeName' => $shift->user->full_name,
                'date' => $shift->shift_date->format('Y-m-d'),
                'type' => $shift->shift_type,
                'start' => $shift->start_time->format('H:i'),
                'end' => $shift->end_time->format('H:i'),
                'notes' => $shift->notes,
                'status' => $shift->status,
                'department' => $shift->user->department,
                'duration' => $shift->duration,
            ]
        ]);
    }

    /**
     * Export schedule data.
     */
    public function export(Request $request)
    {
        $year = $request->get('year', date('Y'));
        $month = $request->get('month', date('n'));
        $department = $request->get('department', 'all');

        $shiftsQuery = Shift::with('user')
            ->forMonth($year, $month)
            ->orderBy('shift_date')
            ->orderBy('start_time');

        if ($department !== 'all') {
            $shiftsQuery->whereHas('user', function ($query) use ($department) {
                $query->where('department', $department);
            });
        }

        $shifts = $shiftsQuery->get();

        $csvData = [];
        $csvData[] = ['Date', 'Employee', 'Department', 'Shift Type', 'Start Time', 'End Time', 'Status', 'Duration (hrs)'];

        foreach ($shifts as $shift) {
            $csvData[] = [
                $shift->shift_date->format('Y-m-d'),
                $shift->user->full_name,
                $shift->user->department,
                $shift->shift_type_label,
                $shift->start_time->format('H:i'),
                $shift->end_time->format('H:i'),
                $shift->status_label,
                $shift->duration,
            ];
        }

        $filename = 'schedule-' . date('Y-m', mktime(0, 0, 0, $month, 1, $year)) . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($csvData) {
            $file = fopen('php://output', 'w');
            foreach ($csvData as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get statistics for the dashboard.
     */
    private function getStats($year, $month, $department = 'all')
    {
        $employeesQuery = User::active();
        $shiftsQuery = Shift::forMonth($year, $month);

        if ($department !== 'all') {
            $employeesQuery->inDepartment($department);
            $shiftsQuery->whereHas('user', function ($query) use ($department) {
                $query->where('department', $department);
            });
        }

        $totalEmployees = $employeesQuery->count();
        $totalShifts = $shiftsQuery->count();

        // Calculate coverage (simplified - shifts scheduled vs possible working days)
        $daysInMonth = Carbon::create($year, $month)->daysInMonth;
        $workingDays = $daysInMonth - (floor($daysInMonth / 7) * 2); // Rough estimate excluding weekends
        $possibleShifts = $totalEmployees * $workingDays;

        $coveragePercent = $possibleShifts > 0 ? round(($totalShifts / $possibleShifts) * 100) : 0;

        return [
            'totalEmployees' => $totalEmployees,
            'totalShifts' => $totalShifts,
            'coveragePercent' => $coveragePercent,
        ];
    }
}
