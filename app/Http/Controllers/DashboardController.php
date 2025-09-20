<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shift;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Reimbursement;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function dashboard()
    {
        // Get shift statistics
        $shiftCount = Shift::where('user_id', auth()->id())->count();
        $shiftDistribution = Shift::where('user_id', auth()->id())
            ->select('shift_type', DB::raw('count(*) as total'))
            ->groupBy('shift_type')
            ->pluck('total', 'shift_type')
            ->toArray();

        // Get attendance data
        $attendanceToday = Attendance::where('attendance_date', Carbon::today())->count();
        $attendanceStats = [
            'on_time' => Attendance::where('status', 'on_time')->count(),
            'late' => Attendance::where('status', 'late')->count(),
            'early' => Attendance::where('status', 'early')->count(),
            'absent' => 0 // You would need to calculate this based on your business logic
        ];

        // Get leave requests
        $pendingLeaves = LeaveRequest::where('status', 'pending')->count();

        // Get reimbursements
        $totalReimbursements = Reimbursement::where('status', 'approved')->sum('amount');

        // Get upcoming shifts
        $upcomingShifts = Shift::where('user_id', auth()->id())
            ->where('shift_date', '>=', Carbon::today())
            ->orderBy('shift_date')
            ->limit(5)
            ->get();

        // Get pending approvals (this would depend on your specific approval logic)
        $pendingApprovals = []; // You would populate this based on your needs

        return view('dashboard', compact(
            'shiftCount',
            'shiftDistribution',
            'attendanceToday',
            'attendanceStats',
            'pendingLeaves',
            'totalReimbursements',
            'upcomingShifts',
            'pendingApprovals'
        ));
    }
}
