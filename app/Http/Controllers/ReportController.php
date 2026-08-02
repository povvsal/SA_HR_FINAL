<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\Payroll;
use App\Models\Position;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function dashboard(): View
    {
        $stats = [
            'total_employees' => User::employees()->count(),
            'total_departments' => Department::count(),
            'total_pos' => Position::count(),
            'total_attendance' => Attendance::count(),
            'total_leave_requests' => LeaveRequest::count(),
            'total_payroll' => Payroll::count(),
            'total_payroll_amount' => Payroll::sum('net_salary'),
            'total_leave_pending' => LeaveRequest::pending()->count(),
        ];

        return view('reports.dashboard', compact('stats'));
    }

    public function employeeReport(Request $request): View
    {
        $query = User::employees()->with(['department', 'position']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('employee_id', 'like', "%{$search}%");
            });
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->input('department_id'));
        }

        if ($request->filled('status')) {
            $query->where('employment_status', $request->input('status'));
        }

        $employees = $query->orderBy('name')->get();
        $departments = Department::all();

        return view('reports.employee', compact('employees', 'departments'));
    }

    public function attendanceReport(Request $request): View
    {
        $query = Attendance::with('employee.department');

        $year = $request->input('year', now()->year);
        $month = $request->input('month', now()->month);

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->input('employee_id'));
        }

        if ($month) {
            $query->whereMonth('date', $month);
        }

        if ($year) {
            $query->whereYear('date', $year);
        }

        $attendances = $query->orderBy('date', 'desc')->get();
        $employees = User::employees()->get();

        $summary = [
            'total_records' => $attendances->count(),
            'present' => $attendances->where('status', 'present')->count(),
            'absent' => $attendances->where('status', 'absent')->count(),
            'late' => $attendances->where('status', 'late')->count(),
            'half_day' => $attendances->where('status', 'half_day')->count(),
            'total_worked_hours' => $attendances->sum('worked_hours'),
            'total_overtime_hours' => $attendances->sum('overtime_hours'),
            'total_late_minutes' => $attendances->sum('late_minutes'),
        ];

        return view('reports.attendance', compact('attendances', 'employees', 'summary', 'year', 'month'));
    }

    public function payrollReport(Request $request): View
    {
        $query = Payroll::with('employee.department');

        $year = $request->input('year', now()->year);

        if ($request->filled('month')) {
            $query->where('month', $request->input('month'));
        }

        if ($year) {
            $query->where('year', $year);
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->input('employee_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $allPayrolls = $query->orderBy('year', 'desc')->orderBy('month', 'desc')->get();
        $payrolls = $query->reorder()->orderBy('year', 'desc')->orderBy('month', 'desc')->paginate(15);
        $employees = User::employees()->get();

        $summary = [
            'total_records' => $allPayrolls->count(),
            'total_base' => $allPayrolls->sum('base_salary'),
            'total_allowance' => $allPayrolls->sum('total_allowance'),
            'total_overtime' => $allPayrolls->sum('total_overtime'),
            'total_bonus' => $allPayrolls->sum('total_bonus'),
            'total_tax' => $allPayrolls->sum('tax_amount'),
            'total_deduction' => $allPayrolls->sum('total_deduction'),
            'total_net' => $allPayrolls->sum('net_salary'),
            'draft' => $allPayrolls->where('status', 'draft')->count(),
            'processed' => $allPayrolls->where('status', 'processed')->count(),
            'paid' => $allPayrolls->where('status', 'paid')->count(),
        ];

        return view('reports.payroll', compact('payrolls', 'employees', 'summary', 'year'));
    }

    public function leaveReport(Request $request): View
    {
        $query = LeaveRequest::with(['employee', 'leaveType']);

        $year = $request->input('year', now()->year);

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->input('employee_id'));
        }

        $query->whereYear('start_date', $year);

        if ($request->filled('leave_type_id')) {
            $query->where('leave_type_id', $request->input('leave_type_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $leaveRequests = $query->orderBy('start_date', 'desc')->get();
        $leaveTypes = LeaveType::all();
        $employees = User::employees()->get();

        $summary = [
            'total' => $leaveRequests->count(),
            'pending' => $leaveRequests->where('status', 'pending')->count(),
            'approved' => $leaveRequests->where('status', 'approved')->count(),
            'rejected' => $leaveRequests->where('status', 'rejected')->count(),
            'total_days' => $leaveRequests->sum('days'),
        ];

        return view('reports.leave', compact('leaveRequests', 'leaveTypes', 'employees', 'summary', 'year'));
    }

    public function departmentReport(Request $request): View
    {
        $departments = Department::withCount('employees')
            ->with('manager')
            ->get();

        return view('reports.department', compact('departments'));
    }

    public function exportExcel($type): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$type.'-report-'.now()->toDateString().'.csv"',
        ];

        $callback = function () use ($type) {
            $file = fopen('php://output', 'w');

            switch ($type) {
                case 'employees':
                    fputcsv($file, ['ID', 'Name', 'Email', 'Employee ID', 'Department', 'Position', 'Hire Date', 'Status']);
                    User::employees()->with(['department', 'position'])->chunk(200, function ($employees) use ($file) {
                        foreach ($employees as $employee) {
                            fputcsv($file, [
                                $employee->id,
                                $employee->name,
                                $employee->email,
                                $employee->employee_id,
                                $employee->department?->name ?? 'N/A',
                                $employee->position?->title ?? 'N/A',
                                $employee->hire_date?->format('Y-m-d') ?? 'N/A',
                                $employee->employment_status,
                            ]);
                        }
                    });
                    break;

                case 'attendance':
                    fputcsv($file, ['ID', 'Employee', 'Date', 'Check In', 'Check Out', 'Status', 'Worked Hours', 'Overtime Hours']);
                    Attendance::with('employee')->chunk(200, function ($attendances) use ($file) {
                        foreach ($attendances as $att) {
                            fputcsv($file, [
                                $att->id,
                                $att->employee?->name ?? 'N/A',
                                $att->date->format('Y-m-d'),
                                $att->check_in,
                                $att->check_out,
                                $att->status,
                                $att->worked_hours,
                                $att->overtime_hours,
                            ]);
                        }
                    });
                    break;

                case 'payroll':
                    fputcsv($file, ['ID', 'Employee', 'Month', 'Year', 'Base Salary', 'Allowance', 'Overtime', 'Bonus', 'Tax', 'Deduction', 'Net Salary', 'Status']);
                    Payroll::with('employee')->chunk(200, function ($payrolls) use ($file) {
                        foreach ($payrolls as $payroll) {
                            fputcsv($file, [
                                $payroll->id,
                                $payroll->employee?->name ?? 'N/A',
                                $payroll->month,
                                $payroll->year,
                                $payroll->base_salary,
                                $payroll->total_allowance,
                                $payroll->total_overtime,
                                $payroll->total_bonus,
                                $payroll->tax_amount,
                                $payroll->total_deduction,
                                $payroll->net_salary,
                                $payroll->status,
                            ]);
                        }
                    });
                    break;

                case 'leave':
                    fputcsv($file, ['ID', 'Employee', 'Leave Type', 'Start Date', 'End Date', 'Days', 'Status', 'Reason']);
                    LeaveRequest::with(['employee', 'leaveType'])->chunk(200, function ($leaves) use ($file) {
                        foreach ($leaves as $leave) {
                            fputcsv($file, [
                                $leave->id,
                                $leave->employee?->name ?? 'N/A',
                                $leave->leaveType?->name ?? 'N/A',
                                $leave->start_date?->format('Y-m-d') ?? 'N/A',
                                $leave->end_date?->format('Y-m-d') ?? 'N/A',
                                $leave->days,
                                $leave->status,
                                $leave->reason ?? '',
                            ]);
                        }
                    });
                    break;

                case 'departments':
                    fputcsv($file, ['ID', 'Name', 'Description', 'Manager', 'Budget', 'Employee Count']);
                    Department::with('manager')->chunk(200, function ($departments) use ($file) {
                        foreach ($departments as $dept) {
                            fputcsv($file, [
                                $dept->id,
                                $dept->name,
                                $dept->description ?? '',
                                $dept->manager?->name ?? 'N/A',
                                $dept->budget,
                                $dept->employees()->count(),
                            ]);
                        }
                    });
                    break;
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
