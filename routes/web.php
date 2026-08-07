<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SalaryComponentController;
use App\Http\Controllers\TaxSettingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        $role = auth()->user()->role;

        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'hr' => redirect()->route('hr.dashboard'),
            'employee' => redirect()->route('employee.dashboard'),
            default => redirect()->route('login'),
        };
    })->name('dashboard');

    Route::middleware('role:admin,hr,employee')->group(function () {
        Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
        Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
        Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo');
    });

    Route::middleware('role:employee')->prefix('employee')->name('employee.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'employeeDashboard'])->name('dashboard');

        Route::post('attendance/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.check-in');
        Route::post('attendance/check-out', [AttendanceController::class, 'checkOut'])->name('attendance.check-out');
        Route::get('attendance/my', [AttendanceController::class, 'myAttendance'])->name('attendance.my');

        Route::get('leaves', [LeaveController::class, 'myRequests'])->name('leaves.my');
        Route::get('leaves/create', [LeaveController::class, 'create'])->name('leaves.create');
        Route::post('leaves', [LeaveController::class, 'store'])->name('leaves.store');
        Route::get('leaves/balance', [LeaveController::class, 'myBalance'])->name('leaves.balance');
        Route::get('leaves/{leaveRequest}', [LeaveController::class, 'show'])->name('leaves.show');
        Route::post('leaves/{leaveRequest}/cancel', [LeaveController::class, 'cancel'])->name('leaves.cancel');

        Route::get('payroll/my', [PayrollController::class, 'myPayroll'])->name('payroll.my');
        Route::get('payroll/{payroll}/pdf', [PayrollController::class, 'payslipPdf'])->name('payroll.pdf');
    });

    Route::middleware('role:admin,hr')->group(function () {
        Route::resource('employees', EmployeeController::class)->except(['show']);
        Route::get('employees/{employee}', [EmployeeController::class, 'show'])->name('employees.show');
        Route::post('employees/{employee}/reset-password', [EmployeeController::class, 'resetPassword'])
            ->name('employees.reset-password');

        Route::post('departments/transfer', [DepartmentController::class, 'transfer'])
            ->name('departments.transfer');
        Route::resource('departments', DepartmentController::class)->except(['show']);
        Route::get('departments/{department}', [DepartmentController::class, 'show'])->name('departments.show');

        Route::resource('positions', PositionController::class)->except(['show']);
        Route::get('positions/{position}', [PositionController::class, 'show'])->name('positions.show');

        Route::get('attendance/report', [AttendanceController::class, 'report'])->name('attendance.report');
        Route::get('attendance/{attendance}/edit', [AttendanceController::class, 'edit'])->name('attendance.edit');
        Route::put('attendance/{attendance}', [AttendanceController::class, 'update'])->name('attendance.update');
        Route::delete('attendance/{attendance}', [AttendanceController::class, 'destroy'])->name('attendance.destroy');
        Route::get('attendance/{attendance}', [AttendanceController::class, 'show'])->name('attendance.show');
        Route::post('attendance', [AttendanceController::class, 'store'])->name('attendance.store');
        Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance.index');

        Route::resource('salary-components', SalaryComponentController::class);

        Route::get('payroll/report', [PayrollController::class, 'report'])->name('payroll.report');
        Route::post('payroll/auto-process', [PayrollController::class, 'processAuto'])->name('payroll.auto-process');
        Route::post('payroll/{payroll}/pay', [PayrollController::class, 'pay'])->name('payroll.pay');
        Route::post('payroll/{payroll}/payslip', [PayrollController::class, 'generatePayslip'])->name('payroll.payslip.generate');
        Route::get('payroll/{payroll}/pdf', [PayrollController::class, 'payslipPdf'])->name('payroll.pdf');
        Route::delete('payroll/{payroll}', [PayrollController::class, 'destroy'])->name('payroll.destroy');
        Route::get('payroll/{payroll}/edit', [PayrollController::class, 'edit'])->name('payroll.edit');
        Route::put('payroll/{payroll}', [PayrollController::class, 'update'])->name('payroll.update');
        Route::post('payroll', [PayrollController::class, 'store'])->name('payroll.store');
        Route::get('payroll/create', [PayrollController::class, 'create'])->name('payroll.create');
        Route::get('payroll', [PayrollController::class, 'index'])->name('payroll.index');
        Route::get('payroll/{payroll}', [PayrollController::class, 'show'])->name('payroll.show');

        Route::post('leave/{leaveRequest}/approve', [LeaveController::class, 'approve'])->name('leave.approve');
        Route::post('leave/{leaveRequest}/reject', [LeaveController::class, 'reject'])->name('leave.reject');
        Route::get('leave/report', [LeaveController::class, 'report'])->name('leave.report');
        Route::get('leave/approvals', [LeaveController::class, 'index'])->name('leave.approvals.index');
        Route::get('leave/{leaveRequest}', [LeaveController::class, 'show'])->name('leave.approvals.show');

        Route::resource('announcements', AnnouncementController::class)->except(['show']);
        Route::get('announcements/{announcement}', [AnnouncementController::class, 'show'])->name('announcements.show');

        Route::get('tax-settings', [TaxSettingController::class, 'index'])->name('tax-settings.index');
        Route::get('tax-settings/create', [TaxSettingController::class, 'create'])->name('tax-settings.create');
        Route::post('tax-settings', [TaxSettingController::class, 'store'])->name('tax-settings.store');
        Route::get('tax-settings/{taxSetting}', [TaxSettingController::class, 'show'])->name('tax-settings.show');
        Route::get('tax-settings/{taxSetting}/edit', [TaxSettingController::class, 'edit'])->name('tax-settings.edit');
        Route::put('tax-settings/{taxSetting}', [TaxSettingController::class, 'update'])->name('tax-settings.update');
        Route::delete('tax-settings/{taxSetting}', [TaxSettingController::class, 'destroy'])->name('tax-settings.destroy');

        Route::prefix('admin')->middleware('role:admin')->name('admin.')->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');
            Route::get('/reports', [ReportController::class, 'dashboard'])->name('reports');
            Route::get('/reports/employee', [ReportController::class, 'employeeReport'])->name('reports.employee');
            Route::get('/reports/attendance', [ReportController::class, 'attendanceReport'])->name('reports.attendance');
            Route::get('/reports/payroll', [ReportController::class, 'payrollReport'])->name('reports.payroll');
            Route::get('/reports/leave', [ReportController::class, 'leaveReport'])->name('reports.leave');
            Route::get('/reports/department', [ReportController::class, 'departmentReport'])->name('reports.department');
            Route::get('/reports/export/{type}', [ReportController::class, 'exportExcel'])->name('reports.export');
        });

        Route::prefix('hr')->middleware('role:hr')->name('hr.')->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'hrDashboard'])->name('dashboard');
            Route::get('/reports', [ReportController::class, 'dashboard'])->name('reports');
            Route::get('/reports/attendance', [ReportController::class, 'attendanceReport'])->name('reports.attendance');
            Route::get('/reports/payroll', [ReportController::class, 'payrollReport'])->name('reports.payroll');
            Route::get('/reports/leave', [ReportController::class, 'leaveReport'])->name('reports.leave');
            Route::get('/reports/department', [ReportController::class, 'departmentReport'])->name('reports.department');
            Route::get('/reports/export/{type}', [ReportController::class, 'exportExcel'])->name('reports.export');
        });
    });
});
