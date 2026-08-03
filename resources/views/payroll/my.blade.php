@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>My Payroll</h1>
    </div>

    <form method="GET">
        <div>
            <div>
                <label>Year</label>
                <input type="number" name="year" value="{{ $year }}">
            </div>
            <button type="submit"> View
            </button>
        </div>
    </form>

    @if($payrolls->isEmpty())
        <div>
            <p>No payroll records found for {{ $year }}.</p>
        </div>
    @else
        <div>
            <table>
                <thead>
                    <tr>
                        <th>Period</th>
                        <th>Base</th>
                        <th>Allowance</th>
                        <th>Overtime</th>
                        <th>Bonus</th>
                        <th>Tax</th>
                        <th>Deduction</th>
                        <th>Net</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payrolls as $payroll)
                        <tr>
                            <td>{{ $payroll->month }}/{{ $payroll->year }}</td>
                            <td>${{ number_format($payroll->base_salary, 2) }}</td>
                            <td>${{ number_format($payroll->total_allowance, 2) }}</td>
                            <td>${{ number_format($payroll->total_overtime, 2) }}</td>
                            <td>${{ number_format($payroll->total_bonus, 2) }}</td>
                            <td>${{ number_format($payroll->tax_amount, 2) }}</td>
                            <td>${{ number_format($payroll->total_deduction, 2) }}</td>
                            <td>${{ number_format($payroll->net_salary, 2) }}</td>
                            <td>
                                <span>
                                    {{ ucfirst($payroll->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('employee.payroll.pdf', $payroll->id) }}" target="_blank">View Payslip</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
