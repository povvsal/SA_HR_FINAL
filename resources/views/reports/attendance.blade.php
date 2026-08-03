@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Attendance Report</h1>
        <div>
            <a href="{{ route('admin.reports') }}">Back to Reports</a>
            <a href="{{ route('admin.reports.export', 'attendance') }}" target="_blank"> Export CSV
            </a>
        </div>
    </div>

    <div>
        <form method="GET">
            <select name="employee_id">
                <option value="">All Employees</option>
                @foreach($employees as $emp)
                    <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                @endforeach
            </select>
            <input type="number" name="month" placeholder="Month (1-12)" value="{{ $month }}">
            <input type="number" name="year" placeholder="Year" value="{{ $year }}">
            <button type="submit"> Generate
            </button>
        </form>
    </div>

    <div>
        <div>
            <p>Present</p>
            <p>{{ $summary['present'] }}</p>
        </div>
        <div>
            <p>Absent</p>
            <p>{{ $summary['absent'] }}</p>
        </div>
        <div>
            <p>Late</p>
            <p>{{ $summary['late'] }}</p>
        </div>
        <div>
            <p>Half Day</p>
            <p>{{ $summary['half_day'] }}</p>
        </div>
    </div>

    <div>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Employee</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Worked</th>
                    <th>Overtime</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $att)
                    <tr>
                        <td>{{ $att->date->format('Y-m-d') }}</td>
                        <td>{{ $att->employee?->name ?? 'N/A' }}</td>
                        <td>{{ $att->check_in?->format('H:i') ?? 'N/A' }}</td>
                        <td>{{ $att->check_out?->format('H:i') ?? 'N/A' }}</td>
                        <td>{{ $att->worked_hours }} hrs</td>
                        <td>{{ $att->overtime_hours }} hrs</td>
                        <td>
                            <span>
                                {{ ucfirst($att->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">No records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
