@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Payroll Report</h1>
        <a href="{{ route('payroll.index') }}">Back</a>
    </div>

    <div>
        <form method="GET">
            <input type="number" name="year" placeholder="Year" value="{{ $year }}">
            <input type="number" name="month" placeholder="Month (1-12)" value="{{ $month ?? '' }}">
            <select name="employee_id">
                <option value="">All Employees</option>
                @foreach(\App\Models\User::employees()->get() as $emp)
                    <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                @endforeach
            </select>
            <select name="status">
                <option value="">All Statuses</option>
                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="processed" {{ request('status') == 'processed' ? 'selected' : '' }}>Processed</option>
                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
            </select>
            <button type="submit"> Generate
            </button>
        </form>
    </div>

    <div>
        <div>
            <p>Total Base</p>
            <p>${{ number_format($summary['total_base'], 2) }}</p>
        </div>
        <div>
            <p>Total Allowance</p>
            <p>${{ number_format($summary['total_allowance'], 2) }}</p>
        </div>
        <div>
            <p>Total Tax</p>
            <p>${{ number_format($summary['total_tax'], 2) }}</p>
        </div>
        <div>
            <p>Total Net</p>
            <p>${{ number_format($summary['total_net'], 2) }}</p>
        </div>
    </div>

    <div>
        <table>
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Period</th>
                    <th>Base</th>
                    <th>Allowance</th>
                    <th>Overtime</th>
                    <th>Bonus</th>
                    <th>Tax</th>
                    <th>Deduction</th>
                    <th>Net</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payrolls as $payroll)
                    <tr>
                        <td>{{ $payroll->employee?->name ?? 'N/A' }}</td>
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
                    </tr>
                @empty
                    <tr><td colspan="10">No payroll records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $payrolls->links() }}
</div>
@endsection
