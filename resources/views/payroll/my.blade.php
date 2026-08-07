@extends('layouts.app')

@section('header', 'My Payroll')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">My Payroll</h1>
    </div>

    <div class="card p-6">
        <form method="GET" class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <label class="form-label">Year</label>
                <input type="number" name="year" value="{{ $year }}" class="form-input">
            </div>
            <div class="flex items-end">
                <button type="submit" class="btn-secondary w-full">View</button>
            </div>
        </form>
    </div>

    @if($payrolls->isEmpty())
        <div class="card p-6">
            <p class="text-sm text-gray-500">No payroll records found for {{ $year }}.</p>
        </div>
    @else
        <div class="card">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="table-th">Period</th>
                            <th class="table-th">Base</th>
                            <th class="table-th">Allowance</th>
                            <th class="table-th">Overtime</th>
                            <th class="table-th">Bonus</th>
                            <th class="table-th">Tax</th>
                            <th class="table-th">Deduction</th>
                            <th class="table-th">Net</th>
                            <th class="table-th">Status</th>
                            <th class="table-th text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payrolls as $payroll)
                            <tr>
                                <td class="table-td">{{ $payroll->month }}/{{ $payroll->year }}</td>
                                <td class="table-td">${{ number_format($payroll->base_salary, 2) }}</td>
                                <td class="table-td">${{ number_format($payroll->total_allowance, 2) }}</td>
                                <td class="table-td">${{ number_format($payroll->total_overtime, 2) }}</td>
                                <td class="table-td">${{ number_format($payroll->total_bonus, 2) }}</td>
                                <td class="table-td">${{ number_format($payroll->tax_amount, 2) }}</td>
                                <td class="table-td">${{ number_format($payroll->total_deduction, 2) }}</td>
                                <td class="table-td font-semibold">${{ number_format($payroll->net_salary, 2) }}</td>
                                <td class="table-td">
                                    <span class="status-badge
                                        @if($payroll->status == 'paid') bg-success-100 text-success-800
                                        @elseif($payroll->status == 'processed') bg-primary-100 text-primary-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst($payroll->status) }}
                                    </span>
                                </td>
                                <td class="table-td text-right">
                                    <a href="{{ route('employee.payroll.pdf', $payroll->id) }}" target="_blank" class="text-sm text-primary-600 hover:underline">View Payslip</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
