@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">Report Dashboard</h1>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow border border-gray-200 p-6 text-center">
            <div class="p-3 bg-blue-100 rounded-full w-12 h-12 mx-auto mb-3 flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4.354a1 1 0 011 0L20 7v10a1 1 0 01-.5 1l-8 4a1 1 0 01-1 0L4.5 18a1 1 0 01-.5-1V7l3.5-2.646z"></path>
                </svg>
            </div>
            <h3 class="font-medium text-gray-900">Employee Reports</h3>
            <p class="text-sm text-gray-500 mt-1">{{ $stats['total_employees'] }} employees</p>
            <a href="{{ route('admin.reports.employee') }}" class="text-blue-600 hover:text-blue-500 text-sm mt-2 inline-block">
                View Details
            </a>
        </div>

        <div class="bg-white rounded-lg shadow border border-gray-200 p-6 text-center">
            <div class="p-3 bg-green-100 rounded-full w-12 h-12 mx-auto mb-3 flex items-center justify-center">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h3 class="font-medium text-gray-900">Attendance Reports</h3>
            <p class="text-sm text-gray-500 mt-1">{{ $stats['total_attendance'] }} records</p>
            <a href="{{ route('admin.reports.attendance') }}" class="text-blue-600 hover:text-blue-500 text-sm mt-2 inline-block">
                View Details
            </a>
        </div>

        <div class="bg-white rounded-lg shadow border border-gray-200 p-6 text-center">
            <div class="p-3 bg-purple-100 rounded-full w-12 h-12 mx-auto mb-3 flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8c-2.21 0-4.21.57-6 1.5V6a6 6 0 016-6 6 6 6 0 016 6v1.5c-1.79-.93-3.79-1.5-6-1.5z"></path>
                </svg>
            </div>
            <h3 class="font-medium text-gray-900">Payroll Reports</h3>
            <p class="text-sm text-gray-500 mt-1">${{ number_format($stats['total_payroll_amount'], 2) }} total</p>
            <a href="{{ route('admin.reports.payroll') }}" class="text-blue-600 hover:text-blue-500 text-sm mt-2 inline-block">
                View Details
            </a>
        </div>

        <div class="bg-white rounded-lg shadow border border-gray-200 p-6 text-center">
            <div class="p-3 bg-yellow-100 rounded-full w-12 h-12 mx-auto mb-3 flex items-center justify-center">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m2 0a2 2 0 11-4 0 2 2 0 014 0zm0 0h2m-2 0h-2m2 0"></path>
                </svg>
            </div>
            <h3 class="font-medium text-gray-900">Leave Reports</h3>
            <p class="text-sm text-gray-500 mt-1">{{ $stats['total_leave_requests'] }} requests</p>
            <a href="{{ route('admin.reports.leave') }}" class="text-blue-600 hover:text-blue-500 text-sm mt-2 inline-block">
                View Details
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Total Departments</h3>
            <p class="text-3xl font-bold text-blue-600">{{ $stats['total_departments'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Total Positions</h3>
            <p class="text-3xl font-bold text-indigo-600">{{ $stats['total_pos'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Pending Leaves</h3>
            <p class="text-3xl font-bold text-yellow-600">{{ $stats['total_leave_pending'] }}</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Export Options</h3>
        <div class="flex flex-wrap gap-4">
            <a href="{{ route('admin.reports.export', 'employees') }}" target="_blank"
                class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                Export Employee Data (CSV)
            </a>
            <a href="{{ route('admin.reports.export', 'attendance') }}" target="_blank"
                class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                Export Attendance Data (CSV)
            </a>
            <a href="{{ route('admin.reports.export', 'payroll') }}" target="_blank"
                class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700">
                Export Payroll Data (CSV)
            </a>
            <a href="{{ route('admin.reports.export', 'leave') }}" target="_blank"
                class="bg-orange-600 text-white px-4 py-2 rounded-md hover:bg-orange-700">
                Export Leave Data (CSV)
            </a>
            <a href="{{ route('admin.reports.export', 'departments') }}" target="_blank"
                class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700">
                Export Department Data (CSV)
            </a>
        </div>
    </div>
</div>
@endsection
