@extends('layouts.app')

@section('header', 'Edit Attendance')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Edit Attendance</h1>
        <a href="{{ route('attendance.index') }}" class="btn-secondary">Back</a>
    </div>

    <div class="card p-6">
        <form method="POST" action="{{ route('attendance.update', $attendance->id) }}" id="attendance-form">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <label class="form-label">Employee</label>
                    <select name="employee_id" class="form-input">
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}" {{ old('employee_id', $attendance->employee_id) == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label">Date</label>
                    <input type="date" name="date" value="{{ old('date', $attendance->date->format('Y-m-d')) }}" readonly class="form-input">
                </div>

                <div>
                    <label class="form-label">Check In</label>
                    <input type="time" name="check_in" value="{{ old('check_in', $attendance->check_in?->format('H:i') ?? '') }}" class="form-input">
                </div>

                <div>
                    <label class="form-label">Check Out</label>
                    <input type="time" name="check_out" value="{{ old('check_out', $attendance->check_out?->format('H:i') ?? '') }}" class="form-input">
                </div>

                <div>
                    <label class="form-label">Status</label>
                    <select name="status" class="form-input">
                        <option value="present" {{ old('status', $attendance->status) == 'present' ? 'selected' : '' }}>Present</option>
                        <option value="absent" {{ old('status', $attendance->status) == 'absent' ? 'selected' : '' }}>Absent</option>
                        <option value="late" {{ old('status', $attendance->status) == 'late' ? 'selected' : '' }}>Late</option>
                        <option value="half_day" {{ old('status', $attendance->status) == 'half_day' ? 'selected' : '' }}>Half Day</option>
                    </select>
                </div>

                <div>
                    <label class="form-label">Late Minutes</label>
                    <input type="number" name="late_minutes" value="{{ old('late_minutes', $attendance->late_minutes) }}" class="form-input">
                </div>

                <div>
                    <label class="form-label">Worked Hours</label>
                    <input type="number" name="worked_hours" step="0.01" value="{{ old('worked_hours', $attendance->worked_hours) }}" class="form-input">
                </div>

                <div>
                    <label class="form-label">Overtime Hours</label>
                    <input type="number" name="overtime_hours" step="0.01" value="{{ old('overtime_hours', $attendance->overtime_hours) }}" class="form-input">
                </div>

                <div class="sm:col-span-2">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" rows="2" class="form-input">{{ old('notes', $attendance->notes) }}</textarea>
                </div>
            </div>
        </form>
    </div>

    <div class="flex justify-end">
        <button type="submit" form="attendance-form" class="btn-primary">Update</button>
    </div>
</div>
@endsection
