@extends('layouts.app')

@section('header', 'Payroll Details')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Payroll #{{ $payroll->id }}</h1>
        <div class="flex gap-3">
            <a href="{{ route('payroll.index') }}" class="btn-secondary">Back</a>
            <a href="{{ route('payroll.edit', $payroll->id) }}" class="btn-secondary">Edit</a>
            <a href="{{ route('payroll.pdf', $payroll->id) }}" target="_blank" class="btn-secondary">PDF Payslip</a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <div class="card p-6">
                <h3 class="mb-4 text-lg font-semibold text-gray-800">Payroll Details</h3>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <div>
                        <label class="form-label">Employee</label>
                        <p class="text-gray-800">{{ $payroll->employee?->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="form-label">Employee ID</label>
                        <p class="text-gray-800">{{ $payroll->employee?->employee_id ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="form-label">Period</label>
                        <p class="text-gray-800">{{ $payroll->month }}/{{ $payroll->year }}</p>
                    </div>
                    <div>
                        <label class="form-label">Status</label>
                        <p class="text-gray-800">
                            <span class="status-badge
                                @if($payroll->status == 'paid') bg-success-100 text-success-800
                                @elseif($payroll->status == 'processed') bg-primary-100 text-primary-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ ucfirst($payroll->status) }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <div class="card p-6">
                <h3 class="mb-4 text-lg font-semibold text-gray-800">Salary Breakdown</h3>
                <table class="table">
                    <tbody>
                        <tr>
                            <td class="table-td font-medium text-gray-600">Base Salary</td>
                            <td class="table-td text-right">${{ number_format($payroll->base_salary, 2) }}</td>
                        </tr>
                        <tr>
                            <td class="table-td font-medium text-gray-600">Allowance</td>
                            <td class="table-td text-right text-success-600">+${{ number_format($payroll->total_allowance, 2) }}</td>
                        </tr>
                        <tr>
                            <td class="table-td font-medium text-gray-600">Overtime</td>
                            <td class="table-td text-right text-success-600">+${{ number_format($payroll->total_overtime, 2) }}</td>
                        </tr>
                        <tr>
                            <td class="table-td font-medium text-gray-600">Bonus</td>
                            <td class="table-td text-right text-success-600">+${{ number_format($payroll->total_bonus, 2) }}</td>
                        </tr>
                        <tr class="border-t-2 border-gray-200">
                            <td class="table-td font-medium text-gray-600">Gross Salary</td>
                            <td class="table-td text-right font-semibold">${{ number_format($payroll->base_salary + $payroll->total_allowance + $payroll->total_overtime + $payroll->total_bonus, 2) }}</td>
                        </tr>
                        <tr>
                            <td class="table-td font-medium text-gray-600">Tax</td>
                            <td class="table-td text-right text-danger-600">-${{ number_format($payroll->tax_amount, 2) }}</td>
                        </tr>
                        <tr>
                            <td class="table-td font-medium text-gray-600">Deductions</td>
                            <td class="table-td text-right text-danger-600">-${{ number_format($payroll->total_deduction, 2) }}</td>
                        </tr>
                        <tr class="border-t-2 border-gray-200 bg-gray-50">
                            <td class="table-td font-bold text-gray-800">Net Salary</td>
                            <td class="table-td text-right font-bold text-primary-600">${{ number_format($payroll->net_salary, 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            @if($payroll->payment_date)
                <div class="card p-6">
                    <label class="form-label">Payment Date</label>
                    <p class="text-gray-800">{{ $payroll->payment_date->format('Y-m-d') }}</p>
                </div>
            @endif

            @if($payroll->approver)
                <div class="card p-6">
                    <label class="form-label">Approved By</label>
                    <p class="text-gray-800">{{ $payroll->approver->name }}</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
