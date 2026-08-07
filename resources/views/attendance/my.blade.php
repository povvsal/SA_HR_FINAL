@extends('layouts.app')

@section('header', 'My Attendance')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-800">My Attendance</h1>

    <div class="card p-6">
        <form method="GET" class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <label class="form-label">Month</label>
                <input type="number" name="month" placeholder="1-12" value="{{ $month }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Year</label>
                <input type="number" name="year" placeholder="e.g. 2024" value="{{ $year }}" class="form-input">
            </div>
            <div class="flex items-end">
                <button type="submit" class="btn-secondary w-full">Apply Filters</button>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th class="table-th">Date</th>
                        <th class="table-th">Check In</th>
                        <th class="table-th">Check Out</th>
                        <th class="table-th">Worked</th>
                        <th class="table-th">Overtime</th>
                        <th class="table-th">Status</th>
                        <th class="table-th">Late</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $att)
                        <tr>
                            <td class="table-td">{{ $att->date->format('Y-m-d') }}</td>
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
                            <td class="table-td">{{ $att->late_minutes }} min</td>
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
</div>
@endsection
