@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">My Payroll</h1>
    </div>

    <form method="GET" class="bg-white rounded-lg shadow border border-gray-200 p-4">
        <div class="flex items-end space-x-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Year</label>
                <input type="number" name="year" value="{{ $year }}"
                    class="block w-24 px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                View
            </button>
        </div>
    </form>

    @if($payrolls->isEmpty())
        <div class="bg-white rounded-lg shadow border border-gray-200 p-6 text-center">
            <p class="text-gray-500">No payroll records found for {{ $year }}.</p>
        </div>
    @else
        <div class="bg-white rounded-lg shadow border border-gray-200 overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Period</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Base</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Allowance</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Overtime</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Bonus</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Tax</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Deduction</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Net</th>
                        <th class="px-6 py-3 center text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($payrolls as $payroll)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $payroll->month }}/{{ $payroll->year }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-right">${{ number_format($payroll->base_salary, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-right">${{ number_format($payroll->total_allowance, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-right">${{ number_format($payroll->total_overtime, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-right">${{ number_format($payroll->total_bonus, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-red-600">${{ number_format($payroll->tax_amount, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-red-600">${{ number_format($payroll->total_deduction, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-semibold">${{ number_format($payroll->net_salary, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="px-2 py-1 text-xs font-medium rounded-full {{ $payroll->getStatusBadgeClass() }}">
                                    {{ ucfirst($payroll->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <a href="{{ route('employee.payroll.pdf', $payroll->id) }}" target="_blank"
                                    class="text-blue-600 hover:text-blue-900 text-sm">View Payslip</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
