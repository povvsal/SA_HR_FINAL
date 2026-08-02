@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">Process Payroll</h1>
        <a href="{{ route('payroll.index') }}" class="text-gray-600 hover:text-gray-900">Back</a>
    </div>

    <form method="POST" action="{{ route('payroll.store') }}" class="bg-white rounded-lg shadow border border-gray-200 p-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Employee *</label>
                <select name="employee_id" required
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 @error('employee_id') border-red-500 @enderror">
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ old('employee_id', $emp->id) == $emp->id ? 'selected' : '' }}>{{ $emp->name }} ({{ $emp->employee_id }})</option>
                    @endforeach
                </select>
                @error('employee_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Month *</label>
                <input type="number" name="month" value="{{ old('month', $currentMonth) }}" min="1" max="12" required
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Year *</label>
                <input type="number" name="year" value="{{ old('year', $currentYear) }}" min="1900" max="2100" required
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Base Salary *</label>
                <input type="number" name="base_salary" value="{{ old('base_salary') }}" step="0.01" required
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Total Allowance</label>
                <input type="number" name="total_allowance" value="{{ old('total_allowance', 0) }}" step="0.01"
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Total Overtime</label>
                <input type="number" name="total_overtime" value="{{ old('total_overtime', 0) }}" step="0.01"
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Total Bonus</label>
                <input type="number" name="total_bonus" value="{{ old('total_bonus', 0) }}" step="0.01"
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tax Amount</label>
                <input type="number" name="tax_amount" value="{{ old('tax_amount', 0) }}" step="0.01"
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Total Deduction</label>
                <input type="number" name="total_deduction" value="{{ old('total_deduction', 0) }}" step="0.01"
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Net Salary *</label>
                <input type="number" name="net_salary" value="{{ old('net_salary') }}" step="0.01" required
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 @error('net_salary') border-red-500 @enderror">
                @error('net_salary') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status *</label>
                <select name="status" required
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                    <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="processed" {{ old('status') == 'processed' ? 'selected' : '' }}>Processed</option>
                    <option value="paid" {{ old('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Payment Date</label>
                <input type="date" name="payment_date" value="{{ old('payment_date') }}"
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>
        </div>

        <div class="flex justify-end mt-6">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
                Process Payroll
            </button>
        </div>
    </form>
</div>
@endsection
