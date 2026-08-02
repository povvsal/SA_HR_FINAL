@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">Payroll Report</h1>
        <div class="flex space-x-2">
            <a href="{{ route('admin.reports') }}" class="text-gray-600 hover:text-gray-900">Back to Reports</a>
            <a href="{{ route('admin.reports.export', 'payroll') }}" target="_blank"
                class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                Export CSV
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow border border-gray-200 p-4">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <select name="employee_id" class="px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                <option value="">All Employees</option>
                @foreach($employees as $emp)
                    <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                @endforeach
            </select>
            <input type="number" name="month" placeholder="Month (1-12)" value="{{ request('month') }}"
                class="px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            <input type="number" name="year" placeholder="Year" value="{{ $year }}"
                class="px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                Generate
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow border border-gray-200 p-4 text-center">
            <p class="text-sm text-gray-500">Total Base</p>
            <p class="text-xl font-bold text-gray-900">${{ number_format($summary['total_base'], 2) }}</p>
        </div>
        <div class="bg-white rounded-lg shadow border border-gray-200 p-4 text-center">
            <p class="text-sm text-gray-500">Total Allowance</p>
            <p class="text-xl font-bold text-green-600">${{ number_format($summary['total_allowance'], 2) }}</p>
        </div>
        <div class="bg-white rounded-lg shadow border border-gray-200 p-4 text-center">
            <p class="text-sm text-gray-500">Total Tax</p>
            <p class="text-xl font-bold text-red-600">${{ number_format($summary['total_tax'], 2) }}</p>
        </div>
        <div class="bg-white rounded-lg shadow border border-gray-200 p-4 text-center">
            <p class="text-sm text-gray-500">Total Net</p>
            <p class="text-xl font-bold text-blue-600">${{ number_format($summary['total_net'], 2) }}</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow border border-gray-200 overflow-x-auto">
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
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($payrolls as $p)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $p->employee?->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $p->month }}/{{ $p->year }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right">${{ number_format($p->base_salary, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right">${{ number_format($p->total_allowance, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right">${{ number_format($p->total_overtime, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right">${{ number_format($p->total_bonus, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-red-600">${{ number_format($p->tax_amount, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-red-600">${{ number_format($p->total_deduction, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-semibold">${{ number_format($p->net_salary, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <span class="px-2 py-1 text-xs font-medium rounded-full {{ $p->getStatusBadgeClass() }}">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="px-6 py-4 text-center text-gray-500">No payroll records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $payrolls->links() }}
</div>
@endsection
