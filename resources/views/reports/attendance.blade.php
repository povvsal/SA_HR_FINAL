@extends('layouts.app')

@section('header', 'Attendance Report')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Attendance Report</h1>
        <div class="flex gap-3">
            <a href="{{ route('admin.reports') }}" class="btn-secondary">Back to Reports</a>
            <a href="{{ route('admin.reports.export', 'attendance') }}" target="_blank" class="btn-secondary">Export CSV</a>
        </div>
    </div>

    <div class="card p-6">
        <form method="GET" class="grid grid-cols-1 gap-4 sm:grid-cols-4">
            <div class="sm:col-span-2">
                <select name="employee_id" class="form-input">
                    <option value="">All Employees</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <input type="number" name="month" placeholder="Month (1-12)" value="{{ $month }}" class="form-input">
            </div>
            <div class="flex items-end">
                <button type="submit" class="btn-secondary w-full">Generate Report</button>
            </div>
        </form>
    </div>

    <div class="card p-6">
        <h3 class="mb-4 text-lg font-semibold text-gray-800">Summary</h3>
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
            <div class="rounded-lg bg-green-50 p-4 text-center">
                <p class="text-sm text-gray-500">Present</p>
                <p class="text-2xl font-bold text-success-600">{{ $summary['present'] }}</p>
            </div>
            <div class="rounded-lg bg-red-50 p-4 text-center">
                <p class="text-sm text-gray-500">Absent</p>
                <p class="text-2xl font-bold text-danger-600">{{ $summary['absent'] }}</p>
            </div>
            <div class="rounded-lg bg-warning-50 p-4 text-center">
                <p class="text-sm text-gray-500">Late</p>
                <p class="text-2xl font-bold text-warning-600">{{ $summary['late'] }}</p>
            </div>
            <div class="rounded-lg bg-gray-50 p-4 text-center">
                <p class="text-sm text-gray-500">Half Day</p>
                <p class="text-2xl font-bold text-gray-600">{{ $summary['half_day'] }}</p>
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
                        <th class="table-th">Overtime</th>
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
                            <td class="table-td">{{ $att->overtime_hours }} hrs</td>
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
                            <td colspan="7" class="table-td text-center text-gray-500">No records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
