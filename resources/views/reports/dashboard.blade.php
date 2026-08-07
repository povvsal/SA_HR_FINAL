@extends('layouts.app')

@section('header', 'Report Dashboard')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-800">Report Dashboard</h1>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <div class="card p-6 text-center">
            <div class="mb-3 flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-primary-100 text-primary-600">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4.354a1 1 0 011 0L20 7v10a1 1 0 01-.5 1l-8 4a1 1 0 01-1 0L4.5 18a1 1 0 01-.5-1V7l3.5-2.646z"></path>
                </svg>
            </div>
            <h3 class="font-semibold text-gray-800">Employee Reports</h3>
            <p class="mt-1 text-sm text-gray-500">{{ $stats['total_employees'] }} employees</p>
            <a href="{{ route('admin.reports.employee') }}" class="text-sm text-primary-600 hover:underline">View Details</a>
        </div>

        <div class="card p-6 text-center">
            <div class="mb-3 flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-primary-100 text-primary-600">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h3 class="font-semibold text-gray-800">Attendance Reports</h3>
            <p class="mt-1 text-sm text-gray-500">{{ $stats['total_attendance'] }} records</p>
            <a href="{{ route('admin.reports.attendance') }}" class="text-sm text-primary-600 hover:underline">View Details</a>
        </div>

        <div class="card p-6 text-center">
            <div class="mb-3 flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-primary-100 text-primary-600">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8c-2.21 0-4.21.57-6 1.5V6a6 6 0 016-6 6 6 6 0 016 6v1.5c-1.79-.93-3.79-1.5-6-1.5z"></path>
                </svg>
            </div>
            <h3 class="font-semibold text-gray-800">Payroll Reports</h3>
            <p class="mt-1 text-sm text-gray-500">${{ number_format($stats['total_payroll_amount'], 2) }} total</p>
            <a href="{{ route('admin.reports.payroll') }}" class="text-sm text-primary-600 hover:underline">View Details</a>
        </div>

        <div class="card p-6 text-center">
            <div class="mb-3 flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-primary-100 text-primary-600">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m2 0a2 2 0 11-4 0 2 2 0 014 0zm0 0h2m-2 0h-2m2 0"></path>
                </svg>
            </div>
            <h3 class="font-semibold text-gray-800">Leave Reports</h3>
            <p class="mt-1 text-sm text-gray-500">{{ $stats['total_leave_requests'] }} requests</p>
            <a href="{{ route('admin.reports.leave') }}" class="text-sm text-primary-600 hover:underline">View Details</a>
        </div>
    </div>

    <div class="card p-6">
        <h3 class="mb-4 text-lg font-semibold text-gray-800">Quick Stats</h3>
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3">
            <div class="rounded-lg bg-gray-50 p-4 text-center">
                <p class="text-sm text-gray-500">Total Departments</p>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['total_departments'] }}</p>
            </div>
            <div class="rounded-lg bg-gray-50 p-4 text-center">
                <p class="text-sm text-gray-500">Total Positions</p>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['total_pos'] }}</p>
            </div>
            <div class="rounded-lg bg-gray-50 p-4 text-center">
                <p class="text-sm text-gray-500">Pending Leaves</p>
                <p class="text-2xl font-bold text-warning-600">{{ $stats['total_leave_pending'] }}</p>
            </div>
        </div>
    </div>

    <div class="card p-6">
        <h3 class="mb-4 text-lg font-semibold text-gray-800">Export Options</h3>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.reports.export', 'employees') }}" target="_blank" class="btn-secondary">Export Employee Data (CSV)</a>
            <a href="{{ route('admin.reports.export', 'attendance') }}" target="_blank" class="btn-secondary">Export Attendance Data (CSV)</a>
            <a href="{{ route('admin.reports.export', 'payroll') }}" target="_blank" class="btn-secondary">Export Payroll Data (CSV)</a>
            <a href="{{ route('admin.reports.export', 'leave') }}" target="_blank" class="btn-secondary">Export Leave Data (CSV)</a>
            <a href="{{ route('admin.reports.export', 'departments') }}" target="_blank" class="btn-secondary">Export Department Data (CSV)</a>
        </div>
    </div>
</div>
@endsection
