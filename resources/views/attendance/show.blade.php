@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Attendance Detail</h1>
        <a href="{{ route('attendance.index') }}">Back</a>
    </div>

    <div>
        <h3>Attendance Record</h3>
        <div>
            <div>
                <label>Employee</label>
                <p>{{ $attendance->employee?->name ?? 'N/A' }}</p>
            </div>
            <div>
                <label>Date</label>
                <p>{{ $attendance->date->format('Y-m-d') }}</p>
            </div>
            <div>
                <label>Check In</label>
                <p>{{ $attendance->check_in?->format('H:i') ?? 'N/A' }}</p>
            </div>
            <div>
                <label>Check Out</label>
                <p>{{ $attendance->check_out?->format('H:i') ?? 'N/A' }}</p>
            </div>
            <div>
                <label>Status</label>
                <p>
                    <span>
                        {{ ucfirst($attendance->status) }}
                    </span>
                </p>
            </div>
            <div>
                <label>Late Minutes</label>
                <p>{{ $attendance->late_minutes }} min</p>
            </div>
            <div>
                <label>Worked Hours</label>
                <p>{{ $attendance->worked_hours }} hrs</p>
            </div>
            <div>
                <label>Overtime Hours</label>
                <p>{{ $attendance->overtime_hours }} hrs</p>
            </div>
        </div>

        @if($attendance->notes)
            <div>
                <label>Notes</label>
                <p>{{ $attendance->notes }}</p>
            </div>
        @endif
    </div>
</div>
@endsection
