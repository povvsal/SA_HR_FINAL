<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\Department;
use App\Models\LeaveRequest;
use App\Models\Payroll;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function adminDashboard(Request $request): View
    {
        $stats = [
            'total_employees' => User::employees()->count(),
            'total_departments' => Department::count(),
            'total_leave_pending' => LeaveRequest::pending()->count(),
            'total_payroll_month' => Payroll::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->where('status', 'processed')
                ->sum('net_salary'),
            'total_attendance_today' => Attendance::today()->count(),
            'recent_employees' => User::employees()
                ->with(['department', 'position'])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get(),
        ];

        return view('dashboard.admin', $stats);
    }

    public function hrDashboard(Request $request): View
    {
        $stats = [
            'total_employees' => User::employees()->count(),
            'total_departments' => Department::count(),
            'total_leave_pending' => LeaveRequest::pending()->count(),
            'attendance_today' => Attendance::today()->count(),
            'recent_leaves' => LeaveRequest::with(['employee', 'leaveType'])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get(),
            'departments' => Department::withCount('employees')->get(),
        ];

        return view('dashboard.hr', $stats);
    }

    public function employeeDashboard(Request $request): View
    {
        $user = $request->user();

        $month = now()->month;
        $year = now()->year;

        $stats = [
            'attendance_today' => Attendance::where('employee_id', $user->id)
                ->today()
                ->first(),
            'attendance_month' => Attendance::where('employee_id', $user->id)
                ->ofMonth($month, $year)
                ->get(),
            'leave_balance' => $user->leaveBalances()
                ->with('leaveType')
                ->where('year', $year)
                ->get(),
            'recent_payrolls' => $user->payrolls()
                ->orderBy('created_at', 'desc')
                ->limit(3)
                ->get(),
            'recent_leaves' => $user->leaveRequests()
                ->with('leaveType')
                ->orderBy('created_at', 'desc')
                ->limit(3)
                ->get(),
            'announcements' => Announcement::active()
                ->forRole($user->role)
                ->orderBy('published_at', 'desc')
                ->limit(5)
                ->get(),
        ];

        return view('dashboard.employee', $stats);
    }
}
