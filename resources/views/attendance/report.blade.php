@extends('layouts.app')

@section('header', 'Attendance Report')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Attendance Report</h1>
        <a href="{{ route('attendance.index') }}" class="btn-secondary">Back to List</a>
    </div>

    <div class="card p-6">
        <form method="GET" class="grid grid-cols-1 gap-4 sm:grid-cols-5">
            <div class="sm:col-span-2">
                <label class="form-label">Employee</label>
                <select name="employee_id" class="form-input">
                    <option value="">All Employees</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Month</label>
                <input type="number" name="month" placeholder="1-12" value="{{ $month }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Year</label>
                <input type="number" name="year" placeholder="e.g. 2024" value="{{ $year }}" class="form-input">
            </div>
            <div class="sm:col-span-5">
                <button type="submit" class="btn-primary">Generate Report</button>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
        <div class="card p-6">
            <h3 class="text-sm font-medium text-gray-500">Summary</h3>
            <div class="mt-3 space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-600">Present</span>
                    <span class="font-semibold text-gray-800">{{ $totalPresent }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Absent</span>
                    <span class="font-semibold text-gray-800">{{ $totalAbsent }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Late</span>
                    <span class="font-semibold text-gray-800">{{ $totalLate }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Half Day</span>
                    <span class="font-semibold text-gray-800">{{ $totalHalfDay }}</span>
                </div>
            </div>
        </div>

        <div class="card p-6">
            <h3 class="text-sm font-medium text-gray-500">Totals</h3>
            <div class="mt-3 space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-600">Total Worked Hours</span>
                    <span class="font-semibold text-gray-800">{{ number_format($totalWorkedHours, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Total Overtime</span>
                    <span class="font-semibold text-gray-800">{{ number_format($totalOvertimeHours, 2) }} hrs</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Total Late Minutes</span>
                    <span class="font-semibold text-gray-800">{{ $totalLateMinutes ?? $attendances->sum('late_minutes') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th class="table-th">Date</th>
                        <th class="table-th">Employee</th>
                        <th class="table-th">Check In</th>
                        <th class="table-th">Check Out</th>
                        <th class="table-th">Worked</th>
                        <th class="table-th">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $att)
                        <tr>
                            <td class="table-td">{{ $att->date->format('Y-m-d') }}</td>
                            <td class="table-td">{{ $att->employee?->name ?? 'N/A' }}</td>
                            <td class="table-td">{{ $att->check_in?->format('H:i') ?? 'N/A' }}</td>
                            <td class="table-td">{{ $att->check_out?->format('H:i') ?? 'N/A' }}</td>
                            <td class="table-td">{{ $att->worked_hours }} hrs</td>
                            <td class="table-td">
                                <span class="status-badge
                                    @if($att->status == 'present') bg-success-100 text-success-800
                                    @elseif($att->status == 'absent') bg-danger-100 text-danger-800
                                    @elseif($att->status == 'late') bg-warning-100 text-warning-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($att->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="table-td text-center text-gray-500">No records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
