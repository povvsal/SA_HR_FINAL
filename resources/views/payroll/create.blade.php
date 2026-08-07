@extends('layouts.app')

@section('header', 'Process Payroll')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Process Payroll</h1>
        <a href="{{ route('payroll.index') }}" class="btn-secondary">Back</a>
    </div>

    <div class="card p-6">
        <form method="POST" action="{{ route('payroll.store') }}" id="payroll-form">
            @csrf
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <div class="sm:col-span-2 lg:col-span-3">
                    <label class="form-label">Employee *</label>
                    <select name="employee_id" required class="form-input @error('employee_id') border-danger-500 @enderror">
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}" {{ old('employee_id', $emp->id) == $emp->id ? 'selected' : '' }}>{{ $emp->name }} ({{ $emp->employee_id }})</option>
                        @endforeach
                    </select>
                    @error('employee_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Month *</label>
                    <input type="number" name="month" value="{{ old('month', $currentMonth) }}" min="1" max="12" required class="form-input">
                </div>

                <div>
                    <label class="form-label">Year *</label>
                    <input type="number" name="year" value="{{ old('year', $currentYear) }}" min="1900" max="2100" required class="form-input">
                </div>

                <div>
                    <label class="form-label">Base Salary *</label>
                    <input type="number" name="base_salary" value="{{ old('base_salary') }}" step="0.01" required class="form-input @error('base_salary') border-danger-500 @enderror">
                    @error('base_salary') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Total Allowance</label>
                    <input type="number" name="total_allowance" value="{{ old('total_allowance', 0) }}" step="0.01" class="form-input">
                </div>

                <div>
                    <label class="form-label">Total Overtime</label>
                    <input type="number" name="total_overtime" value="{{ old('total_overtime', 0) }}" step="0.01" class="form-input">
                </div>

                <div>
                    <label class="form-label">Total Bonus</label>
                    <input type="number" name="total_bonus" value="{{ old('total_bonus', 0) }}" step="0.01" class="form-input">
                </div>

                <div>
                    <label class="form-label">Tax Amount</label>
                    <input type="number" name="tax_amount" value="{{ old('tax_amount', 0) }}" step="0.01" class="form-input">
                </div>

                <div>
                    <label class="form-label">Total Deduction</label>
                    <input type="number" name="total_deduction" value="{{ old('total_deduction', 0) }}" step="0.01" class="form-input">
                </div>

                <div>
                    <label class="form-label">Net Salary *</label>
                    <input type="number" name="net_salary" value="{{ old('net_salary') }}" step="0.01" required class="form-input @error('net_salary') border-danger-500 @enderror">
                    @error('net_salary') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Status *</label>
                    <select name="status" required class="form-input @error('status') border-danger-500 @enderror">
                        <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="processed" {{ old('status') == 'processed' ? 'selected' : '' }}>Processed</option>
                        <option value="paid" {{ old('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                    </select>
                    @error('status') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Payment Date</label>
                    <input type="date" name="payment_date" value="{{ old('payment_date') }}" class="form-input">
                </div>
            </div>
        </form>
    </div>

    <div class="flex justify-end">
        <button type="submit" form="payroll-form" class="btn-primary">Process Payroll</button>
    </div>
</div>
@endsection
