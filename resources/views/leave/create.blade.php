@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Apply for Leave</h1>
        <a href="{{ route('employee.leaves.my') }}">My Leaves</a>
    </div>

    <form method="POST" action="{{ route('employee.leaves.store') }}">
        @csrf

        <div>
            <div>
                <label>Leave Type *</label>
                <select name="leave_type_id" required>
                    <option value="">Select Leave Type</option>
                    @foreach($leaveTypes as $type)
                        <option value="{{ $type->id }}" {{ old('leave_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }} ({{ $type->default_days }} days)</option>
                    @endforeach
                </select>
                @error('leave_type_id') <p>{{ $message }}</p> @enderror
            </div>

            <div>
                <label>Available Balance</label>
                <select name="balance_info" disabled>
                    @foreach($leaveTypes as $type)
                        @php
                            $bal = $balances->where('leave_type_id', $type->id)->first();
                        @endphp
                        <option value="{{ $type->id }}">{{ $type->name }}: {{ $bal?->remaining_days ?? $type->default_days }} / {{ $bal?->total_days ?? $type->default_days }} days</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Start Date *</label>
                <input type="date" name="start_date" value="{{ old('start_date') }}" required>
                @error('start_date') <p>{{ $message }}</p> @enderror
            </div>

            <div>
                <label>End Date *</label>
                <input type="date" name="end_date" value="{{ old('end_date') }}" required>
                @error('end_date') <p>{{ $message }}</p> @enderror
            </div>

            <div>
                <label>Reason</label>
                <textarea name="reason" rows="3">{{ old('reason') }}</textarea>
            </div>
        </div>

        <div>
            <button type="submit"> Submit Request
            </button>
        </div>
    </form>
</div>
@endsection
