@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Edit Attendance</h1>
        <a href="{{ route('attendance.index') }}">Back</a>
    </div>

    <form method="POST" action="{{ route('attendance.update', $attendance->id) }}">
        @csrf
        @method('PUT')

        <div>
            <div>
                <label>Employee</label>
                <select name="employee_id">
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ old('employee_id', $attendance->employee_id) == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Date</label>
                <input type="date" name="date" value="{{ old('date', $attendance->date->format('Y-m-d')) }}" readonly
>
            </div>

            <div>
                <label>Check In</label>
                <input type="time" name="check_in" value="{{ old('check_in', $attendance->check_in?->format('H:i') ?? '') }}">
            </div>

            <div>
                <label>Check Out</label>
                <input type="time" name="check_out" value="{{ old('check_out', $attendance->check_out?->format('H:i') ?? '') }}">
            </div>

            <div>
                <label>Status</label>
                <select name="status">
                    <option value="present" {{ old('status', $attendance->status) == 'present' ? 'selected' : '' }}>Present</option>
                    <option value="absent" {{ old('status', $attendance->status) == 'absent' ? 'selected' : '' }}>Absent</option>
                    <option value="late" {{ old('status', $attendance->status) == 'late' ? 'selected' : '' }}>Late</option>
                    <option value="half_day" {{ old('status', $attendance->status) == 'half_day' ? 'selected' : '' }}>Half Day</option>
                </select>
            </div>

            <div>
                <label>Late Minutes</label>
                <input type="number" name="late_minutes" value="{{ old('late_minutes', $attendance->late_minutes) }}">
            </div>

            <div>
                <label>Worked Hours</label>
                <input type="number" name="worked_hours" step="0.01" value="{{ old('worked_hours', $attendance->worked_hours) }}">
            </div>

            <div>
                <label>Overtime Hours</label>
                <input type="number" name="overtime_hours" step="0.01" value="{{ old('overtime_hours', $attendance->overtime_hours) }}">
            </div>

            <div>
                <label>Notes</label>
                <textarea name="notes" rows="2">{{ old('notes', $attendance->notes) }}</textarea>
            </div>
        </div>

        <div>
            <button type="submit">Update</button>
        </div>
    </form>
</div>
@endsection
