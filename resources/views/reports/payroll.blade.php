@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Payroll Report</h1>
        <div>
            <a href="{{ route('admin.reports') }}">Back to Reports</a>
            <a href="{{ route('admin.reports.export', 'payroll') }}" target="_blank"> Export CSV
            </a>
        </div>
    </div>

    <div>
        <form method="GET">
            <select name="employee_id">
                <option value="">All Employees</option>
                @foreach($employees as $emp)
                    <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                @endforeach
            </select>
            <input type="number" name="month" placeholder="Month (1-12)" value="{{ request('month') }}">
            <input type="number" name="year" placeholder="Year" value="{{ $year }}">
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
                @forelse($payrolls as $p)
                    <tr>
                        <td>{{ $p->employee?->name ?? 'N/A' }}</td>
                        <td>{{ $p->month }}/{{ $p->year }}</td>
                        <td>${{ number_format($p->base_salary, 2) }}</td>
                        <td>${{ number_format($p->total_allowance, 2) }}</td>
                        <td>${{ number_format($p->total_overtime, 2) }}</td>
                        <td>${{ number_format($p->total_bonus, 2) }}</td>
                        <td>${{ number_format($p->tax_amount, 2) }}</td>
                        <td>${{ number_format($p->total_deduction, 2) }}</td>
                        <td>${{ number_format($p->net_salary, 2) }}</td>
                        <td>
                            <span>
                                {{ ucfirst($p->status) }}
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
