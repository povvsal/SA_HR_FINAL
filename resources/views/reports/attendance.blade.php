@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">Attendance Report</h1>
        <div class="flex space-x-2">
            <a href="{{ route('admin.reports') }}" class="text-gray-600 hover:text-gray-900">Back to Reports</a>
            <a href="{{ route('admin.reports.export', 'attendance') }}" target="_blank"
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
            <input type="number" name="month" placeholder="Month (1-12)" value="{{ $month }}"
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
            <p class="text-sm text-gray-500">Present</p>
            <p class="text-2xl font-bold text-green-600">{{ $summary['present'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow border border-gray-200 p-4 text-center">
            <p class="text-sm text-gray-500">Absent</p>
            <p class="text-2xl font-bold text-red-600">{{ $summary['absent'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow border border-gray-200 p-4 text-center">
            <p class="text-sm text-gray-500">Late</p>
            <p class="text-2xl font-bold text-yellow-600">{{ $summary['late'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow border border-gray-200 p-4 text-center">
            <p class="text-sm text-gray-500">Half Day</p>
            <p class="text-2xl font-bold text-orange-600">{{ $summary['half_day'] }}</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow border border-gray-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Employee</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Check In</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Check Out</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Worked</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Overtime</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($attendances as $att)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $att->date->format('Y-m-d') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $att->employee?->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $att->check_in?->format('H:i') ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $att->check_out?->format('H:i') ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900">{{ $att->worked_hours }} hrs</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900">{{ $att->overtime_hours }} hrs</td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <span class="px-2 py-1 text-xs font-medium rounded-full {{ $att->getStatusBadgeClass() }}">
                                {{ ucfirst($att->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-4 text-center text-gray-500">No records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
