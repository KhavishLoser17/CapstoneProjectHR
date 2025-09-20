<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LeaveController extends Controller
{
    public function leave()
    {
        $employee = User::find(Auth::id());

        if (!$employee) {
            return redirect()->back()->with('error', 'Employee record not found.');
        }

        // Get leave requests for the current employee
        $leaveRequests = LeaveRequest::where('employee_id', $employee->id)
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Calculate leave statistics
        $approvedLeaves = LeaveRequest::where('employee_id', $employee->id)->where('status', 'approved')->count();
        $pendingLeaves  = LeaveRequest::where('employee_id', $employee->id)->where('status', 'pending')->count();
        $rejectedLeaves = LeaveRequest::where('employee_id', $employee->id)->where('status', 'rejected')->count();

        // Calculate days used this year for each leave type
        $currentYear = Carbon::now()->year;

        $annualDaysUsed = LeaveRequest::where('employee_id', $employee->id)
            ->where('leave_type', 'Annual Leave')
            ->where('status', 'approved')
            ->whereYear('start_date', $currentYear)
            ->get()
            ->sum(fn($leave) => Carbon::parse($leave->start_date)->diffInDays(Carbon::parse($leave->end_date)) + 1);

        $sickDaysUsed = LeaveRequest::where('employee_id', $employee->id)
            ->where('leave_type', 'Sick Leave')
            ->where('status', 'approved')
            ->whereYear('start_date', $currentYear)
            ->get()
            ->sum(fn($leave) => Carbon::parse($leave->start_date)->diffInDays(Carbon::parse($leave->end_date)) + 1);

        $personalDaysUsed = LeaveRequest::where('employee_id', $employee->id)
            ->where('leave_type', 'Personal Leave')
            ->where('status', 'approved')
            ->whereYear('start_date', $currentYear)
            ->get()
            ->sum(fn($leave) => Carbon::parse($leave->start_date)->diffInDays(Carbon::parse($leave->end_date)) + 1);

        // Remaining balance
        $annualDaysRemaining   = ($employee->vacation_days_per_year ?? 20) - $annualDaysUsed;
        $sickDaysRemaining     = ($employee->sick_days_per_year ?? 10) - $sickDaysUsed;
        $personalDaysRemaining = ($employee->personal_days ?? 5) - $personalDaysUsed;

        return view('leave.leave', compact(
            'employee',
            'leaveRequests',
            'approvedLeaves',
            'pendingLeaves',
            'rejectedLeaves',
            'annualDaysUsed',
            'sickDaysUsed',
            'personalDaysUsed',
            'annualDaysRemaining',
            'sickDaysRemaining',
            'personalDaysRemaining'
        ));
    }

    public function store(Request $request)
    {
        $employee = User::find(Auth::id());

        if (!$employee) {
            return response()->json(['success' => false, 'message' => 'Employee record not found.']);
        }

        $validated = $request->validate([
            'leaveType' => 'required|string|max:255',
            'startDate' => 'required|date|after_or_equal:today',
            'endDate'   => 'required|date|after_or_equal:startDate',
            'reason'    => 'required|string|max:1000',
            'contact'   => 'required|in:yes,no',
            'handover'  => 'nullable|string|max:1000'
        ]);

        $startDate = Carbon::parse($validated['startDate']);
        $endDate   = Carbon::parse($validated['endDate']);
        $daysDiff  = $startDate->diffInDays($endDate) + 1;

        // Check balance
        $currentYear = Carbon::now()->year;
        $usedDays = LeaveRequest::where('employee_id', $employee->id)
            ->where('leave_type', $validated['leaveType'])
            ->where('status', 'approved')
            ->whereYear('start_date', $currentYear)
            ->get()
            ->sum(fn($leave) => Carbon::parse($leave->start_date)->diffInDays(Carbon::parse($leave->end_date)) + 1);

        $availableDays = match ($validated['leaveType']) {
            'Annual Leave'   => ($employee->vacation_days_per_year ?? 20) - $usedDays,
            'Sick Leave'     => ($employee->sick_days_per_year ?? 10) - $usedDays,
            'Personal Leave' => ($employee->personal_days ?? 5) - $usedDays,
            default          => $daysDiff
        };

        if ($daysDiff > $availableDays && in_array($validated['leaveType'], ['Annual Leave', 'Sick Leave', 'Personal Leave'])) {
            return response()->json([
                'success' => false,
                'message' => "Insufficient leave balance. You have {$availableDays} days remaining for {$validated['leaveType']}."
            ]);
        }

        // Overlap check
        $overlapping = LeaveRequest::where('employee_id', $employee->id)
            ->where('status', '!=', 'rejected')
            ->where(function ($q) use ($startDate, $endDate) {
                $q->whereBetween('start_date', [$startDate, $endDate])
                  ->orWhereBetween('end_date', [$startDate, $endDate])
                  ->orWhere(function ($qq) use ($startDate, $endDate) {
                      $qq->where('start_date', '<=', $startDate)->where('end_date', '>=', $endDate);
                  });
            })
            ->exists();

        if ($overlapping) {
            return response()->json([
                'success' => false,
                'message' => 'You already have a leave request for the selected dates.'
            ]);
        }

        LeaveRequest::create([
            'employee_id'        => $employee->id,
            'leave_type'         => $validated['leaveType'],
            'start_date'         => $validated['startDate'],
            'end_date'           => $validated['endDate'],
            'reason'             => $validated['reason'],
            'contact_availability' => $validated['contact'],
            'handover_notes'     => $validated['handover'] ?? null,
            'status'             => 'pending',
            'days_requested'     => $daysDiff
        ]);

        return redirect()->back()->with([
            'success' => true,
            'message' => 'Leave request submitted successfully!'
        ]);
    }

    public function cancel($id)
    {
        $employee = User::find(Auth::id());

        $leaveRequest = LeaveRequest::where('id', $id)
            ->where('employee_id', $employee->id)
            ->where('status', 'pending')
            ->first();

        if (!$leaveRequest) {
            return response()->json([
                'success' => false,
                'message' => 'Leave request not found or cannot be cancelled.'
            ]);
        }

        $leaveRequest->update(['status' => 'cancelled']);

        return response()->json([
            'success' => true,
            'message' => 'Leave request cancelled successfully!'
        ]);
    }

    public function history()
    {
        $employee = User::find(Auth::id());

        $leaveRequests = LeaveRequest::where('employee_id', $employee->id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('leave.history', compact('leaveRequests', 'employee'));
    }

    public function reject($id, Request $request)
    {
        if (!in_array(Auth::user()->role, ['admin', 'secretary'])) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to reject leave requests.'
            ], 403);
        }

        $leaveRequest = LeaveRequest::find($id);
        if (!$leaveRequest) {
            return response()->json(['success' => false, 'message' => 'Leave request not found.']);
        }

        $validated = $request->validate([
            'reason' => 'required|string|max:500'
        ]);

        $leaveRequest->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['reason']
        ]);

        return response()->json(['success' => true, 'message' => 'Leave request rejected successfully!']);
    }

    public function approve($id)
    {
        if (!in_array(Auth::user()->role, ['admin', 'secretary'])) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to approve leave requests.'
            ], 403);
        }

        $leaveRequest = LeaveRequest::find($id);
        if (!$leaveRequest) {
            return response()->json(['success' => false, 'message' => 'Leave request not found.']);
        }

        $leaveRequest->update([
            'status'      => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now()
        ]);

        return response()->json(['success' => true, 'message' => 'Leave request approved successfully!']);
    }
}
