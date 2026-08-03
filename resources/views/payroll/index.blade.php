@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Payroll</h1>
        <div>
            <a href="{{ route('payroll.create') }}"> Process Payroll
            </a>
            <form method="POST" action="{{ route('payroll.auto-process') }}">
                @csrf
                <input type="hidden" name="month" value="{{ now()->month }}">
                <input type="hidden" name="year" value="{{ now()->year }}">
                <button type="submit"
                    onclick="return confirm('Auto-process payroll for all employees for this month?')"> Auto Process
                </button>
            </form>
            <a href="{{ route('payroll.report') }}"> Reports
            </a>
        </div>
    </div>

    <div>
        <form method="GET">
            <select name="employee_id">
                <option value="">All Employees</option>
                @foreach($employees ?? [] as $emp)
                    <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                @endforeach
            </select>
            <input type="number" name="month" placeholder="Month (1-12)" value="{{ request('month') }}">
            <input type="number" name="year" placeholder="Year" value="{{ request('year') }}">
            <select name="status">
                <option value="">All Statuses</option>
                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="processed" {{ request('status') == 'processed' ? 'selected' : '' }}>Processed</option>
                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
            </select>
            <button type="submit"> Filter
            </button>
        </form>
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
                    <th>Actions</th>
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
                        <td>
                            <a href="{{ route('payroll.show', $payroll->id) }}">View</a>
                            <a href="{{ route('payroll.edit', $payroll->id) }}">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="11">No payroll records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $payrolls->links() }}
</div>
@endsection
