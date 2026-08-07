@extends('layouts.app')

@section('header', 'Edit Payroll')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Edit Payroll</h1>
        <a href="{{ route('payroll.index') }}" class="btn-secondary">Back</a>
    </div>

    <div class="card p-6">
        <form method="POST" action="{{ route('payroll.update', $payroll->id) }}" id="payroll-form">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <div class="sm:col-span-2 lg:col-span-3">
                    <label class="form-label">Employee</label>
                    <p class="text-gray-800">{{ $payroll->employee?->name ?? 'N/A' }}</p>
                </div>

                <div>
                    <label class="form-label">Base Salary</label>
                    <input type="number" name="base_salary" value="{{ old('base_salary', $payroll->base_salary) }}" step="0.01" class="form-input">
                </div>

                <div>
                    <label class="form-label">Total Allowance</label>
                    <input type="number" name="total_allowance" value="{{ old('total_allowance', $payroll->total_allowance) }}" step="0.01" class="form-input">
                </div>

                <div>
                    <label class="form-label">Total Overtime</label>
                    <input type="number" name="total_overtime" value="{{ old('total_overtime', $payroll->total_overtime) }}" step="0.01" class="form-input">
                </div>

                <div>
                    <label class="form-label">Total Bonus</label>
                    <input type="number" name="total_bonus" value="{{ old('total_bonus', $payroll->total_bonus) }}" step="0.01" class="form-input">
                </div>

                <div>
                    <label class="form-label">Tax Amount</label>
                    <input type="number" name="tax_amount" value="{{ old('tax_amount', $payroll->tax_amount) }}" step="0.01" class="form-input">
                </div>

                <div>
                    <label class="form-label">Total Deduction</label>
                    <input type="number" name="total_deduction" value="{{ old('total_deduction', $payroll->total_deduction) }}" step="0.01" class="form-input">
                </div>

                <div>
                    <label class="form-label">Net Salary</label>
                    <input type="number" name="net_salary" value="{{ old('net_salary', $payroll->net_salary) }}" step="0.01" class="form-input">
                </div>

                <div>
                    <label class="form-label">Status</label>
                    <select name="status" class="form-input">
                        <option value="draft" {{ old('status', $payroll->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="processed" {{ old('status', $payroll->status) == 'processed' ? 'selected' : '' }}>Processed</option>
                        <option value="paid" {{ old('status', $payroll->status) == 'paid' ? 'selected' : '' }}>Paid</option>
                    </select>
                </div>

                <div>
                    <label class="form-label">Payment Date</label>
                    <input type="date" name="payment_date" value="{{ old('payment_date', $payroll->payment_date?->format('Y-m-d')) }}" class="form-input">
                </div>
            </div>
        </form>
    </div>

    <div class="flex justify-end">
        <button type="submit" form="payroll-form" class="btn-primary">Update</button>
    </div>
</div>
@endsection
