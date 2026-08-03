@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Payroll #{{ $payroll->id }}</h1>
        <div>
            <a href="{{ route('payroll.index') }}">Back</a>
            <a href="{{ route('payroll.edit', $payroll->id) }}">Edit</a>
            <a href="{{ route('payroll.pdf', $payroll->id) }}" target="_blank">PDF Payslip</a>
        </div>
    </div>

    <div>
        <h3>Payroll Details</h3>
        <div>
            <div>
                <label>Employee</label>
                <p>{{ $payroll->employee?->name ?? 'N/A' }}</p>
            </div>
            <div>
                <label>Employee ID</label>
                <p>{{ $payroll->employee?->employee_id ?? 'N/A' }}</p>
            </div>
            <div>
                <label>Period</label>
                <p>{{ $payroll->month }}/{{ $payroll->year }}</p>
            </div>
            <div>
                <label>Status</label>
                <p>
                    <span>
                        {{ ucfirst($payroll->status) }}
                    </span>
                </p>
            </div>
        </div>

        <div>
            <h4>Salary Breakdown</h4>
            <table>
                <tbody>
                    <tr>
                        <td>Base Salary</td>
                        <td>${{ number_format($payroll->base_salary, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Allowance</td>
                        <td>${{ number_format($payroll->total_allowance, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Overtime</td>
                        <td>${{ number_format($payroll->total_overtime, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Bonus</td>
                        <td>${{ number_format($payroll->total_bonus, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Gross Salary</td>
                        <td>${{ number_format($payroll->base_salary + $payroll->total_allowance + $payroll->total_overtime + $payroll->total_bonus, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Tax</td>
                        <td>-${{ number_format($payroll->tax_amount, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Deductions</td>
                        <td>-${{ number_format($payroll->total_deduction, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Net Salary</td>
                        <td>${{ number_format($payroll->net_salary, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if($payroll->payment_date)
            <div>
                <label>Payment Date</label>
                <p>{{ $payroll->payment_date->format('Y-m-d') }}</p>
            </div>
        @endif

        @if($payroll->approver)
            <div>
                <label>Approved By</label>
                <p>{{ $payroll->approver->name }}</p>
            </div>
        @endif
    </div>
</div>
@endsection
