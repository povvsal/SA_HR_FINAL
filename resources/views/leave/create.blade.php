@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">Apply for Leave</h1>
        <a href="{{ route('employee.leaves.my') }}" class="text-gray-600 hover:text-gray-900">My Leaves</a>
    </div>

    <form method="POST" action="{{ route('employee.leaves.store') }}" class="bg-white rounded-lg shadow border border-gray-200 p-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Leave Type *</label>
                <select name="leave_type_id" required
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 @error('leave_type_id') border-red-500 @enderror">
                    <option value="">Select Leave Type</option>
                    @foreach($leaveTypes as $type)
                        <option value="{{ $type->id }}" {{ old('leave_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }} ({{ $type->default_days }} days)</option>
                    @endforeach
                </select>
                @error('leave_type_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Available Balance</label>
                <select name="balance_info" disabled
                    class="block w-full border-gray-300 rounded-md bg-gray-100">
                    @foreach($leaveTypes as $type)
                        @php
                            $bal = $balances->where('leave_type_id', $type->id)->first();
                        @endphp
                        <option value="{{ $type->id }}">{{ $type->name }}: {{ $bal?->remaining_days ?? $type->default_days }} / {{ $bal?->total_days ?? $type->default_days }} days</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Start Date *</label>
                <input type="date" name="start_date" value="{{ old('start_date') }}" required
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 @error('start_date') border-red-500 @enderror">
                @error('start_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">End Date *</label>
                <input type="date" name="end_date" value="{{ old('end_date') }}" required
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 @error('end_date') border-red-500 @enderror">
                @error('end_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Reason</label>
                <textarea name="reason" rows="3"
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">{{ old('reason') }}</textarea>
            </div>
        </div>

        <div class="flex justify-end mt-6">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
                Submit Request
            </button>
        </div>
    </form>
</div>
@endsection
