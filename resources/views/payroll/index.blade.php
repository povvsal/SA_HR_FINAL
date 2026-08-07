@extends('layouts.app')

@section('header', 'Payroll')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Payroll</h1>
        <div class="flex gap-3">
            <a href="{{ route('payroll.create') }}" class="btn-primary">Process Payroll</a>
            <form method="POST" action="{{ route('payroll.auto-process') }}" class="inline">
                @csrf
                <input type="hidden" name="month" value="{{ now()->month }}">
                <input type="hidden" name="year" value="{{ now()->year }}">
                <button type="submit" onclick="return confirm('Auto-process payroll for all employees for this month?')" class="btn-secondary">
                    Auto Process
                </button>
            </form>
            <a href="{{ route('payroll.report') }}" class="btn-secondary">Reports</a>
        </div>
    </div>

    <div class="card p-6">
        <form method="GET" class="grid grid-cols-1 gap-4 sm:grid-cols-6">
            <div class="sm:col-span-2">
                <select name="employee_id" class="form-input">
                    <option value="">All Employees</option>
                    @foreach($employees ?? [] as $emp)
                        <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <input type="number" name="month" placeholder="Month (1-12)" value="{{ request('month') }}" class="form-input">
            </div>
            <div>
                <input type="number" name="year" placeholder="Year" value="{{ request('year') }}" class="form-input">
            </div>
            <div>
                <select name="status" class="form-input">
                    <option value="">All Statuses</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="processed" {{ request('status') == 'processed' ? 'selected' : '' }}>Processed</option>
                    <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="btn-secondary w-full">Apply Filters</button>
            </div>
            <div class="sm:col-span-6">
                <button type="submit" class="btn-primary">Filter</button>
            </div>
        </form>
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
                        <th class="table-th text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payrolls as $payroll)
                        <tr>
                            <td class="table-td">{{ $payroll->employee?->name ?? 'N/A' }}</td>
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
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('payroll.show', $payroll->id) }}" class="text-sm text-primary-600 hover:underline">View</a>
                                    <a href="{{ route('payroll.edit', $payroll->id) }}" class="text-sm text-gray-600 hover:text-primary-600">Edit</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="table-td text-center text-gray-500">No payroll records found.</td>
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
