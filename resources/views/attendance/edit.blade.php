@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">Edit Attendance</h1>
        <a href="{{ route('attendance.index') }}" class="text-gray-600 hover:text-gray-900">Back</a>
    </div>

    <form method="POST" action="{{ route('attendance.update', $attendance->id) }}" class="bg-white rounded-lg shadow border border-gray-200 p-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Employee</label>
                <select name="employee_id" class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ old('employee_id', $attendance->employee_id) == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                <input type="date" name="date" value="{{ old('date', $attendance->date->format('Y-m-d')) }}" readonly
                    class="block w-full border-gray-300 rounded-md bg-gray-100">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Check In</label>
                <input type="time" name="check_in" value="{{ old('check_in', $attendance->check_in?->format('H:i') ?? '') }}"
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Check Out</label>
                <input type="time" name="check_out" value="{{ old('check_out', $attendance->check_out?->format('H:i') ?? '') }}"
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                    <option value="present" {{ old('status', $attendance->status) == 'present' ? 'selected' : '' }}>Present</option>
                    <option value="absent" {{ old('status', $attendance->status) == 'absent' ? 'selected' : '' }}>Absent</option>
                    <option value="late" {{ old('status', $attendance->status) == 'late' ? 'selected' : '' }}>Late</option>
                    <option value="half_day" {{ old('status', $attendance->status) == 'half_day' ? 'selected' : '' }}>Half Day</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Late Minutes</label>
                <input type="number" name="late_minutes" value="{{ old('late_minutes', $attendance->late_minutes) }}"
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Worked Hours</label>
                <input type="number" name="worked_hours" step="0.01" value="{{ old('worked_hours', $attendance->worked_hours) }}"
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Overtime Hours</label>
                <input type="number" name="overtime_hours" step="0.01" value="{{ old('overtime_hours', $attendance->overtime_hours) }}"
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                <textarea name="notes" rows="2"
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">{{ old('notes', $attendance->notes) }}</textarea>
            </div>
        </div>

        <div class="flex justify-end mt-6">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">Update</button>
        </div>
    </form>
</div>
@endsection
