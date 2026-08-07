<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAttendanceRequest;
use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $query = Attendance::with('employee.department', 'employee.position');

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->input('employee_id'));
        }

        if ($request->filled('date')) {
            $query->whereDate('date', $request->input('date'));
        }

        if ($request->filled('month')) {
            $month = $request->input('month');
            $query->whereMonth('date', $month);
        }

        $attendances = $query->orderBy('date', 'desc')->paginate(15);

        $employees = User::employees()->with('department')->get();

        return view('attendance.index', compact('attendances', 'employees'));
    }

    public function checkIn(Request $request): RedirectResponse
    {
        $employee = $request->user();
        $today = now()->toDateString();

        $existing = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $today)
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'You have already checked in today.');
        }

        $checkInTime = now()->format('H:i:s');
        $lateMinutes = 0;

        if (now()->gt(now()->setTimeFrom('09:00:00'))) {
            $lateMinutes = (int) now()->setTimeFrom('09:00:00')->diffInMinutes(now());
        }

        Attendance::create([
            'employee_id' => $employee->id,
            'date' => $today,
            'check_in' => $checkInTime,
            'status' => $lateMinutes > 0 ? 'late' : 'present',
            'late_minutes' => $lateMinutes,
            'worked_hours' => 0,
        ]);

        return redirect()->back()->with('success', 'Checked in successfully.');
    }

    public function checkOut(Request $request): RedirectResponse
    {
        $employee = $request->user();
        $today = now()->toDateString();

        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $today)
            ->first();

        if (! $attendance) {
            return redirect()->back()->with('error', 'You have not checked in yet.');
        }

        if ($attendance->check_out) {
            return redirect()->back()->with('error', 'You have already checked out today.');
        }

        $checkOutTime = now()->format('H:i:s');
        $checkInDatetime = Carbon::parse($attendance->date.' '.$attendance->check_in);
        $checkOutDatetime = Carbon::parse($attendance->date.' '.$checkOutTime);
        $workedHours = $checkInDatetime->diffInMinutes($checkOutDatetime) / 60;

        $overtimeHours = max(0, $workedHours - 8);

        $attendance->update([
            'check_out' => $checkOutTime,
            'worked_hours' => round($workedHours, 2),
            'overtime_hours' => round($overtimeHours, 2),
        ]);

        return redirect()->back()->with('success', 'Checked out successfully.');
    }

    public function store(StoreAttendanceRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Attendance::create($data);

        return redirect()->route('attendance.index')
            ->with('success', 'Attendance recorded successfully.');
    }

    public function show(Attendance $attendance): View
    {
        $attendance->load('employee');

        return view('attendance.show', compact('attendance'));
    }

    public function edit(Attendance $attendance): View
    {
        $attendance->load('employee');
        $employees = User::employees()->get();

        return view('attendance.edit', compact('attendance', 'employees'));
    }

    public function update(Request $request, Attendance $attendance): RedirectResponse
    {
        $request->validate([
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i',
            'status' => 'required|in:present,absent,late,half_day',
            'late_minutes' => 'nullable|integer|min:0',
            'worked_hours' => 'nullable|numeric|min:0',
            'overtime_hours' => 'nullable|numeric|min:0',
        ]);

        $attendance->update($request->only([
            'check_in', 'check_out', 'status', 'late_minutes',
            'worked_hours', 'overtime_hours', 'notes',
        ]));

        return redirect()->route('attendance.index')
            ->with('success', 'Attendance updated successfully.');
    }

    public function destroy(Attendance $attendance): RedirectResponse
    {
        $attendance->delete();

        return redirect()->route('attendance.index')
            ->with('success', 'Attendance record deleted successfully.');
    }

    public function report(Request $request): View
    {
        $query = Attendance::with('employee.department');

        $employeeId = $request->input('employee_id');
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        if ($employeeId) {
            $query->where('employee_id', $employeeId);
        }

        if ($month) {
            $query->whereMonth('date', $month);
        }

        if ($year) {
            $query->whereYear('date', $year);
        }

        $attendances = $query->orderBy('date', 'desc')->get();
        $employees = User::employees()->get();

        $totalPresent = $attendances->where('status', 'present')->count();
        $totalAbsent = $attendances->where('status', 'absent')->count();
        $totalLate = $attendances->where('status', 'late')->count();
        $totalHalfDay = $attendances->where('status', 'half_day')->count();

        $totalWorkedHours = $attendances->sum('worked_hours');
        $totalOvertimeHours = $attendances->sum('overtime_hours');

        return view('attendance.report', compact(
            'attendances',
            'employees',
            'totalPresent',
            'totalAbsent',
            'totalLate',
            'totalHalfDay',
            'totalWorkedHours',
            'totalOvertimeHours',
            'month',
            'year'
        ));
    }

    public function myAttendance(Request $request): View
    {
        $employee = $request->user();
        $query = Attendance::where('employee_id', $employee->id);

        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        $query->whereMonth('date', $month)->whereYear('date', $year);

        $attendances = $query->orderBy('date', 'desc')->get();

        return view('attendance.my', compact('attendances', 'month', 'year'));
    }
}
