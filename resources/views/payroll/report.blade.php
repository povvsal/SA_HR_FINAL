@extends('layouts.app')

@section('header', 'Payroll Report')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Payroll Report</h1>
        <a href="{{ route('payroll.index') }}" class="btn-secondary">Back</a>
    </div>

    <div class="card p-6">
        <form method="GET" class="grid grid-cols-1 gap-4 sm:grid-cols-7">
            <div>
                <input type="number" name="year" placeholder="Year" value="{{ $year }}" class="form-input">
            </div>
            <div>
                <input type="number" name="month" placeholder="Month (1-12)" value="{{ $month ?? '' }}" class="form-input">
            </div>
            <div class="sm:col-span-2">
                <select name="employee_id" class="form-input">
                    <option value="">All Employees</option>
                    @foreach(\App\Models\User::employees()->get() as $emp)
                        <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="status" class="form-input">
                    <option value="">All Statuses</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="processed" {{ request('status') == 'processed' ? 'selected' : '' }}>Processed</option>
                    <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <button type="submit" class="btn-primary w-full">Generate Report</button>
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
