@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">Attendance</h1>
        <a href="{{ route('attendance.report') }}" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
            Reports
        </a>
    </div>

    <div class="bg-white rounded-lg shadow border border-gray-200 p-4">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <select name="employee_id" class="px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                <option value="">All Employees</option>
                @foreach($employees as $emp)
                    <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                @endforeach
            </select>
            <input type="date" name="date" value="{{ request('date') }}"
                class="px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            <input type="number" name="month" placeholder="Month (1-12)" value="{{ request('month') }}"
                class="px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            <button type="submit" class="bg-gray-100 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-200">
                Filter
            </button>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow border border-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Employee</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Check In</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Check Out</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Worked</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($attendances as $att)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $att->date->format('Y-m-d') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $att->employee?->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $att->check_in?->format('H:i') ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $att->check_out?->format('H:i') ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $att->worked_hours }} hrs</td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <span class="px-2 py-1 text-xs font-medium rounded-full {{ $att->getStatusBadgeClass() }}">
                                {{ ucfirst($att->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right space-x-1">
                            <a href="{{ route('attendance.show', $att->id) }}" class="text-blue-600 hover:text-blue-900 text-sm">View</a>
                            <a href="{{ route('attendance.edit', $att->id) }}" class="text-indigo-600 hover:text-indigo-900 text-sm">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-4 text-center text-gray-500">No attendance records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $attendances->links() }}
</div>
@endsection
