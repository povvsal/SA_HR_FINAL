@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">Payroll #{{ $payroll->id }}</h1>
        <div class="flex space-x-2">
            <a href="{{ route('payroll.index') }}" class="text-gray-600 hover:text-gray-900">Back</a>
            <a href="{{ route('payroll.edit', $payroll->id) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Edit</a>
            <a href="{{ route('payroll.pdf', $payroll->id) }}" target="_blank" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">PDF Payslip</a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Payroll Details</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="text-sm font-medium text-gray-500">Employee</label>
                <p class="text-gray-900">{{ $payroll->employee?->name ?? 'N/A' }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Employee ID</label>
                <p class="text-gray-900">{{ $payroll->employee?->employee_id ?? 'N/A' }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Period</label>
                <p class="text-gray-900">{{ $payroll->month }}/{{ $payroll->year }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Status</label>
                <p class="text-gray-900">
                    <span class="px-2 py-1 text-xs font-medium rounded-full {{ $payroll->getStatusBadgeClass() }}">
                        {{ ucfirst($payroll->status) }}
                    </span>
                </p>
            </div>
        </div>

        <div class="mt-6 border-t pt-4">
            <h4 class="text-md font-semibold text-gray-900 mb-3">Salary Breakdown</h4>
            <table class="w-full">
                <tbody class="divide-y divide-gray-200">
                    <tr>
                        <td class="py-2 text-gray-600">Base Salary</td>
                        <td class="py-2 text-right">${{ number_format($payroll->base_salary, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="py-2 text-gray-600">Allowance</td>
                        <td class="py-2 text-right">${{ number_format($payroll->total_allowance, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="py-2 text-gray-600">Overtime</td>
                        <td class="py-2 text-right">${{ number_format($payroll->total_overtime, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="py-2 text-gray-600">Bonus</td>
                        <td class="py-2 text-right">${{ number_format($payroll->total_bonus, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="py-2 text-gray-600 font-semibold">Gross Salary</td>
                        <td class="py-2 text-right font-semibold">${{ number_format($payroll->base_salary + $payroll->total_allowance + $payroll->total_overtime + $payroll->total_bonus, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="py-2 text-gray-600">Tax</td>
                        <td class="py-2 text-right text-red-600">-${{ number_format($payroll->tax_amount, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="py-2 text-gray-600">Deductions</td>
                        <td class="py-2 text-right text-red-600">-${{ number_format($payroll->total_deduction, 2) }}</td>
                    </tr>
                    <tr class="border-t">
                        <td class="py-3 font-semibold text-gray-900">Net Salary</td>
                        <td class="py-3 text-right font-bold text-lg text-green-600">${{ number_format($payroll->net_salary, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if($payroll->payment_date)
            <div class="mt-4">
                <label class="text-sm font-medium text-gray-500">Payment Date</label>
                <p class="text-gray-900">{{ $payroll->payment_date->format('Y-m-d') }}</p>
            </div>
        @endif

        @if($payroll->approver)
            <div class="mt-2">
                <label class="text-sm font-medium text-gray-500">Approved By</label>
                <p class="text-gray-900">{{ $payroll->approver->name }}</p>
            </div>
        @endif
    </div>
</div>
@endsection
