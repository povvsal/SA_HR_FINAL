@extends('layouts.app')

@section('header', 'Payroll Report')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Payroll Report</h1>
        <div class="flex gap-3">
            <a href="{{ route('admin.reports') }}" class="btn-secondary">Back to Reports</a>
            <a href="{{ route('admin.reports.export', 'payroll') }}" target="_blank" class="btn-secondary">Export CSV</a>
        </div>
    </div>

    <div class="card p-6">
        <form method="GET" class="grid grid-cols-1 gap-4 sm:grid-cols-4">
            <div class="sm:col-span-2">
                <select name="employee_id" class="form-input">
                    <option value="">All Employees</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <input type="number" name="month" placeholder="Month (1-12)" value="{{ request('month') }}" class="form-input">
            </div>
            <div class="flex items-end">
                <button type="submit" class="btn-secondary w-full">Generate Report</button>
            </div>
        </form>
    </div>

    <div class="card p-6">
        <h3 class="mb-4 text-lg font-semibold text-gray-800">Summary</h3>
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
            <div class="rounded-lg bg-gray-50 p-4 text-center">
                <p class="text-sm text-gray-500">Total Base</p>
                <p class="text-xl font-bold text-gray-800">${{ number_format($summary['total_base'], 2) }}</p>
            </div>
            <div class="rounded-lg bg-green-50 p-4 text-center">
                <p class="text-sm text-gray-500">Total Allowance</p>
                <p class="text-xl font-bold text-success-600">${{ number_format($summary['total_allowance'], 2) }}</p>
            </div>
            <div class="rounded-lg bg-red-50 p-4 text-center">
                <p class="text-sm text-gray-500">Total Tax</p>
                <p class="text-xl font-bold text-danger-600">${{ number_format($summary['total_tax'], 2) }}</p>
            </div>
            <div class="rounded-lg bg-primary-50 p-4 text-center">
                <p class="text-sm text-gray-500">Total Net</p>
                <p class="text-xl font-bold text-primary-600">${{ number_format($summary['total_net'], 2) }}</p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th class="table-th">Employee</th>
                        <th class="table-th">Period</th>
                        <th class="table-th">Base</th>
                        <th class="table-th">Allowance</th>
                        <th class="table-th">Overtime</th>
                        <th class="table-th">Bonus</th>
                        <th class="table-th">Tax</th>
                        <th class="table-th">Deduction</th>
                        <th class="table-th">Net</th>
                        <th class="table-th">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payrolls as $p)
                        <tr>
                            <td class="table-td">{{ $p->employee?->name ?? 'N/A' }}</td>
                            <td class="table-td">{{ $p->month }}/{{ $p->year }}</td>
                            <td class="table-td">${{ number_format($p->base_salary, 2) }}</td>
                            <td class="table-td">${{ number_format($p->total_allowance, 2) }}</td>
                            <td class="table-td">${{ number_format($p->total_overtime, 2) }}</td>
                            <td class="table-td">${{ number_format($p->total_bonus, 2) }}</td>
                            <td class="table-td">${{ number_format($p->tax_amount, 2) }}</td>
                            <td class="table-td">${{ number_format($p->total_deduction, 2) }}</td>
                            <td class="table-td font-semibold">${{ number_format($p->net_salary, 2) }}</td>
                            <td class="table-td">
                                <span class="status-badge
                                    @if($p->status == 'paid') bg-success-100 text-success-800
                                    @elseif($p->status == 'processed') bg-primary-100 text-primary-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($p->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="table-td text-center text-gray-500">No payroll records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $payrolls->links() }}
    </div>
</div>
@endsection
