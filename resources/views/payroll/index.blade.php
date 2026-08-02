@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">Payroll</h1>
        <div class="flex space-x-2">
            <a href="{{ route('payroll.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                Process Payroll
            </a>
            <form method="POST" action="{{ route('payroll.auto-process') }}" class="inline-block">
                @csrf
                <input type="hidden" name="month" value="{{ now()->month }}">
                <input type="hidden" name="year" value="{{ now()->year }}">
                <button type="submit"
                    class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700"
                    onclick="return confirm('Auto-process payroll for all employees for this month?')">
                    Auto Process
                </button>
            </form>
            <a href="{{ route('payroll.report') }}" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700">
                Reports
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow border border-gray-200 p-4">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <select name="employee_id" class="px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                <option value="">All Employees</option>
                @foreach($employees ?? [] as $emp)
                    <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                @endforeach
            </select>
            <input type="number" name="month" placeholder="Month (1-12)" value="{{ request('month') }}"
                class="px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            <input type="number" name="year" placeholder="Year" value="{{ request('year') }}"
                class="px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            <select name="status" class="px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                <option value="">All Statuses</option>
                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="processed" {{ request('status') == 'processed' ? 'selected' : '' }}>Processed</option>
                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
            </select>
            <button type="submit" class="bg-gray-100 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-200 md:col-span-4">
                Filter
            </button>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow border border-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Employee</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Period</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Base</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Allowance</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Overtime</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Bonus</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Tax</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Deduction</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Net</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($payrolls as $payroll)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $payroll->employee?->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $payroll->month }}/{{ $payroll->year }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900">${{ number_format($payroll->base_salary, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900">${{ number_format($payroll->total_allowance, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900">${{ number_format($payroll->total_overtime, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900">${{ number_format($payroll->total_bonus, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900">${{ number_format($payroll->tax_amount, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900">${{ number_format($payroll->total_deduction, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-semibold text-gray-900">${{ number_format($payroll->net_salary, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <span class="px-2 py-1 text-xs font-medium rounded-full {{ $payroll->getStatusBadgeClass() }}">
                                {{ ucfirst($payroll->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right space-x-1">
                            <a href="{{ route('payroll.show', $payroll->id) }}" class="text-blue-600 hover:text-blue-900 text-sm">View</a>
                            <a href="{{ route('payroll.edit', $payroll->id) }}" class="text-indigo-600 hover:text-indigo-900 text-sm">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="11" class="px-6 py-4 text-center text-gray-500">No payroll records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $payrolls->links() }}
</div>
@endsection
