@extends('layouts.app')

@section('header', 'Attendance')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Attendance</h1>
        <a href="{{ route('attendance.report') }}" class="btn-secondary">Reports</a>
    </div>

    <div class="card p-6">
        <form method="GET" class="grid grid-cols-1 gap-4 sm:grid-cols-5">
            <div class="sm:col-span-2">
                <select name="employee_id" class="form-input">
                    <option value="">All Employees</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <input type="date" name="date" value="{{ request('date') }}" class="form-input">
            </div>
            <div>
                <input type="number" name="month" placeholder="Month (1-12)" value="{{ request('month') }}" class="form-input">
            </div>
            <div class="flex items-end">
                <button type="submit" class="btn-secondary w-full">Apply Filters</button>
            </div>
            <div class="sm:col-span-5">
                <button type="submit" class="btn-primary">Filter</button>
            </div>
        </form>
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
                        <th class="table-th text-right">Actions</th>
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
                            <td class="table-td text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('attendance.show', $att->id) }}" class="text-sm text-primary-600 hover:underline">View</a>
                                    <a href="{{ route('attendance.edit', $att->id) }}" class="text-sm text-gray-600 hover:text-primary-600">Edit</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="table-td text-center text-gray-500">No attendance records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $attendances->links() }}
    </div>
</div>
@endsection
