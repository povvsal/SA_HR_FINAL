@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Edit Payroll</h1>
        <a href="{{ route('payroll.index') }}">Back</a>
    </div>

    <form method="POST" action="{{ route('payroll.update', $payroll->id) }}">
        @csrf
        @method('PUT')

        <div>
            <div>
                <label>Base Salary</label>
                <input type="number" name="base_salary" value="{{ old('base_salary', $payroll->base_salary) }}" step="0.01">
            </div>
            <div>
                <label>Total Allowance</label>
                <input type="number" name="total_allowance" value="{{ old('total_allowance', $payroll->total_allowance) }}" step="0.01">
            </div>
            <div>
                <label>Total Overtime</label>
                <input type="number" name="total_overtime" value="{{ old('total_overtime', $payroll->total_overtime) }}" step="0.01">
            </div>
            <div>
                <label>Total Bonus</label>
                <input type="number" name="total_bonus" value="{{ old('total_bonus', $payroll->total_bonus) }}" step="0.01">
            </div>
            <div>
                <label>Tax Amount</label>
                <input type="number" name="tax_amount" value="{{ old('tax_amount', $payroll->tax_amount) }}" step="0.01">
            </div>
            <div>
                <label>Total Deduction</label>
                <input type="number" name="total_deduction" value="{{ old('total_deduction', $payroll->total_deduction) }}" step="0.01">
            </div>
            <div>
                <label>Net Salary</label>
                <input type="number" name="net_salary" value="{{ old('net_salary', $payroll->net_salary) }}" step="0.01">
            </div>
            <div>
                <label>Status</label>
                <select name="status">
                    <option value="draft" {{ old('status', $payroll->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="processed" {{ old('status', $payroll->status) == 'processed' ? 'selected' : '' }}>Processed</option>
                    <option value="paid" {{ old('status', $payroll->status) == 'paid' ? 'selected' : '' }}>Paid</option>
                </select>
            </div>
            <div>
                <label>Payment Date</label>
                <input type="date" name="payment_date" value="{{ old('payment_date', $payroll->payment_date?->format('Y-m-d')) }}">
            </div>
        </div>

        <div>
            <button type="submit">Update</button>
        </div>
    </form>
</div>
@endsection
