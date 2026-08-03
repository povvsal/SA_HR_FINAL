@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Report Dashboard</h1>
    </div>

    <div>
        <div>
            <div>
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4.354a1 1 0 011 0L20 7v10a1 1 0 01-.5 1l-8 4a1 1 0 01-1 0L4.5 18a1 1 0 01-.5-1V7l3.5-2.646z"></path>
                </svg>
            </div>
            <h3>Employee Reports</h3>
            <p>{{ $stats['total_employees'] }} employees</p>
            <a href="{{ route('admin.reports.employee') }}"> View Details
            </a>
        </div>

        <div>
            <div>
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h3>Attendance Reports</h3>
            <p>{{ $stats['total_attendance'] }} records</p>
            <a href="{{ route('admin.reports.attendance') }}"> View Details
            </a>
        </div>

        <div>
            <div>
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8c-2.21 0-4.21.57-6 1.5V6a6 6 0 016-6 6 6 6 0 016 6v1.5c-1.79-.93-3.79-1.5-6-1.5z"></path>
                </svg>
            </div>
            <h3>Payroll Reports</h3>
            <p>${{ number_format($stats['total_payroll_amount'], 2) }} total</p>
            <a href="{{ route('admin.reports.payroll') }}"> View Details
            </a>
        </div>

        <div>
            <div>
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m2 0a2 2 0 11-4 0 2 2 0 014 0zm0 0h2m-2 0h-2m2 0"></path>
                </svg>
            </div>
            <h3>Leave Reports</h3>
            <p>{{ $stats['total_leave_requests'] }} requests</p>
            <a href="{{ route('admin.reports.leave') }}"> View Details
            </a>
        </div>
    </div>

    <div>
        <div>
            <h3>Total Departments</h3>
            <p>{{ $stats['total_departments'] }}</p>
        </div>
        <div>
            <h3>Total Positions</h3>
            <p>{{ $stats['total_pos'] }}</p>
        </div>
        <div>
            <h3>Pending Leaves</h3>
            <p>{{ $stats['total_leave_pending'] }}</p>
        </div>
    </div>

    <div>
        <h3>Export Options</h3>
        <div>
            <a href="{{ route('admin.reports.export', 'employees') }}" target="_blank"> Export Employee Data (CSV)
            </a>
            <a href="{{ route('admin.reports.export', 'attendance') }}" target="_blank"> Export Attendance Data (CSV)
            </a>
            <a href="{{ route('admin.reports.export', 'payroll') }}" target="_blank"> Export Payroll Data (CSV)
            </a>
            <a href="{{ route('admin.reports.export', 'leave') }}" target="_blank"> Export Leave Data (CSV)
            </a>
            <a href="{{ route('admin.reports.export', 'departments') }}" target="_blank"> Export Department Data (CSV)
            </a>
        </div>
    </div>
</div>
@endsection
