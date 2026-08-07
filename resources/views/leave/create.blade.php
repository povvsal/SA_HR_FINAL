@extends('layouts.app')

@section('header', 'Apply for Leave')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Apply for Leave</h1>
        <a href="{{ route('employee.leaves.my') }}" class="btn-secondary">My Leaves</a>
    </div>

    <div class="card p-6">
        <form method="POST" action="{{ route('employee.leaves.store') }}" id="leave-form">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="form-label">Leave Type *</label>
                    <select name="leave_type_id" required class="form-input @error('leave_type_id') border-danger-500 @enderror">
                        <option value="">Select Leave Type</option>
                        @foreach($leaveTypes as $type)
                            <option value="{{ $type->id }}" {{ old('leave_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }} ({{ $type->default_days }} days)</option>
                        @endforeach
                    </select>
                    @error('leave_type_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Available Balance</label>
                    <select name="balance_info" disabled class="form-input">
                        @foreach($leaveTypes as $type)
                            @php
                                $bal = $balances->where('leave_type_id', $type->id)->first();
                            @endphp
                            <option value="{{ $type->id }}">{{ $type->name }}: {{ $bal?->remaining_days ?? $type->default_days }} / {{ $bal?->total_days ?? $type->default_days }} days</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="form-label">Start Date *</label>
                        <input type="date" name="start_date" value="{{ old('start_date') }}" required class="form-input @error('start_date') border-danger-500 @enderror">
                        @error('start_date') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="form-label">End Date *</label>
                        <input type="date" name="end_date" value="{{ old('end_date') }}" required class="form-input @error('end_date') border-danger-500 @enderror">
                        @error('end_date') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="form-label">Reason</label>
                    <textarea name="reason" rows="3" class="form-input">{{ old('reason') }}</textarea>
                </div>
            </div>
        </form>
    </div>

    <div class="flex justify-end">
        <button type="submit" form="leave-form" class="btn-primary">Submit Request</button>
    </div>
</div>
@endsection
