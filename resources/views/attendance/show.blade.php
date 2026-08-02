@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">Attendance Detail</h1>
        <a href="{{ route('attendance.index') }}" class="text-gray-600 hover:text-gray-900">Back</a>
    </div>

    <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Attendance Record</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="text-sm font-medium text-gray-500">Employee</label>
                <p class="text-gray-900">{{ $attendance->employee?->name ?? 'N/A' }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Date</label>
                <p class="text-gray-900">{{ $attendance->date->format('Y-m-d') }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Check In</label>
                <p class="text-gray-900">{{ $attendance->check_in?->format('H:i') ?? 'N/A' }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Check Out</label>
                <p class="text-gray-900">{{ $attendance->check_out?->format('H:i') ?? 'N/A' }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Status</label>
                <p class="text-gray-900">
                    <span class="px-2 py-1 text-xs font-medium rounded-full {{ $attendance->getStatusBadgeClass() }}">
                        {{ ucfirst($attendance->status) }}
                    </span>
                </p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Late Minutes</label>
                <p class="text-gray-900">{{ $attendance->late_minutes }} min</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Worked Hours</label>
                <p class="text-gray-900">{{ $attendance->worked_hours }} hrs</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Overtime Hours</label>
                <p class="text-gray-900">{{ $attendance->overtime_hours }} hrs</p>
            </div>
        </div>

        @if($attendance->notes)
            <div class="mt-4">
                <label class="text-sm font-medium text-gray-500">Notes</label>
                <p class="text-gray-900">{{ $attendance->notes }}</p>
            </div>
        @endif
    </div>
</div>
@endsection
