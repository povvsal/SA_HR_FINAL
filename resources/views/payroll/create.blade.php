@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Process Payroll</h1>
        <a href="{{ route('payroll.index') }}">Back</a>
    </div>

    <form method="POST" action="{{ route('payroll.store') }}">
        @csrf

        <div>
            <div>
                <label>Employee *</label>
                <select name="employee_id" required>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ old('employee_id', $emp->id) == $emp->id ? 'selected' : '' }}>{{ $emp->name }} ({{ $emp->employee_id }})</option>
                    @endforeach
                </select>
                @error('employee_id') <p>{{ $message }}</p> @enderror
            </div>

            <div>
                <label>Month *</label>
                <input type="number" name="month" value="{{ old('month', $currentMonth) }}" min="1" max="12" required>
            </div>

            <div>
                <label>Year *</label>
                <input type="number" name="year" value="{{ old('year', $currentYear) }}" min="1900" max="2100" required>
            </div>

            <div>
                <label>Base Salary *</label>
                <input type="number" name="base_salary" value="{{ old('base_salary') }}" step="0.01" required>
            </div>

            <div>
                <label>Total Allowance</label>
                <input type="number" name="total_allowance" value="{{ old('total_allowance', 0) }}" step="0.01">
            </div>

            <div>
                <label>Total Overtime</label>
                <input type="number" name="total_overtime" value="{{ old('total_overtime', 0) }}" step="0.01">
            </div>

            <div>
                <label>Total Bonus</label>
                <input type="number" name="total_bonus" value="{{ old('total_bonus', 0) }}" step="0.01">
            </div>

            <div>
                <label>Tax Amount</label>
                <input type="number" name="tax_amount" value="{{ old('tax_amount', 0) }}" step="0.01">
            </div>

            <div>
                <label>Total Deduction</label>
                <input type="number" name="total_deduction" value="{{ old('total_deduction', 0) }}" step="0.01">
            </div>

            <div>
                <label>Net Salary *</label>
                <input type="number" name="net_salary" value="{{ old('net_salary') }}" step="0.01" required>
                @error('net_salary') <p>{{ $message }}</p> @enderror
            </div>

            <div>
                <label>Status *</label>
                <select name="status" required>
                    <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="processed" {{ old('status') == 'processed' ? 'selected' : '' }}>Processed</option>
                    <option value="paid" {{ old('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                </select>
            </div>

            <div>
                <label>Payment Date</label>
                <input type="date" name="payment_date" value="{{ old('payment_date') }}">
            </div>
        </div>

        <div>
            <button type="submit"> Process Payroll
            </button>
        </div>
    </form>
</div>
@endsection
