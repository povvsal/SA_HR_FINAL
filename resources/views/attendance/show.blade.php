@extends('layouts.app')

@section('header', 'Attendance Detail')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Attendance Detail</h1>
        <a href="{{ route('attendance.index') }}" class="btn-secondary">Back</a>
    </div>

    <div class="card p-6">
        <h3 class="mb-4 text-lg font-semibold text-gray-800">Attendance Record</h3>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <label class="form-label">Employee</label>
                <p class="text-gray-800">{{ $attendance->employee?->name ?? 'N/A' }}</p>
            </div>
            <div>
                <label class="form-label">Date</label>
                <p class="text-gray-800">{{ $attendance->date->format('Y-m-d') }}</p>
            </div>
            <div>
                <label class="form-label">Check In</label>
                <p class="text-gray-800">{{ $attendance->check_in?->format('H:i') ?? 'N/A' }}</p>
            </div>
            <div>
                <label class="form-label">Check Out</label>
                <p class="text-gray-800">{{ $attendance->check_out?->format('H:i') ?? 'N/A' }}</p>
            </div>
            <div>
                <label class="form-label">Status</label>
                <p class="text-gray-800">
                    <span class="status-badge
                        @if($attendance->status == 'present') bg-success-100 text-success-800
                        @elseif($attendance->status == 'absent') bg-danger-100 text-danger-800
                        @elseif($attendance->status == 'late') bg-warning-100 text-warning-800
                        @else bg-gray-100 text-gray-800 @endif">
                        {{ ucfirst($attendance->status) }}
                    </span>
                </p>
            </div>
            <div>
                <label class="form-label">Late Minutes</label>
                <p class="text-gray-800">{{ $attendance->late_minutes }} min</p>
            </div>
            <div>
                <label class="form-label">Worked Hours</label>
                <p class="text-gray-800">{{ $attendance->worked_hours }} hrs</p>
            </div>
            <div>
                <label class="form-label">Overtime Hours</label>
                <p class="text-gray-800">{{ $attendance->overtime_hours }} hrs</p>
            </div>
        </div>

        @if($attendance->notes)
            <div class="mt-4">
                <label class="form-label">Notes</label>
                <p class="text-gray-800">{{ $attendance->notes }}</p>
            </div>
        @endif
    </div>
</div>
@endsection
