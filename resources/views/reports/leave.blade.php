@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Leave Report</h1>
        <div>
            <a href="{{ route('admin.reports') }}">Back to Reports</a>
            <a href="{{ route('admin.reports.export', 'leave') }}" target="_blank"> Export CSV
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
            <select name="leave_type_id">
                <option value="">All Types</option>
                @foreach($leaveTypes as $type)
                    <option value="{{ $type->id }}" {{ request('leave_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                @endforeach
            </select>
            <input type="number" name="year" placeholder="Year" value="{{ $year }}">
            <button type="submit"> Generate
            </button>
        </form>
    </div>

    <div>
        <div>
            <p>Total</p>
            <p>{{ $summary['total'] }}</p>
        </div>
        <div>
            <p>Approved</p>
            <p>{{ $summary['approved'] }}</p>
        </div>
        <div>
            <p>Rejected</p>
            <p>{{ $summary['rejected'] }}</p>
        </div>
        <div>
            <p>Total Days</p>
            <p>{{ $summary['total_days'] }}</p>
        </div>
    </div>

    <div>
        <table>
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Type</th>
                    <th>Period</th>
                    <th>Days</th>
                    <th>Status</th>
                    <th>Reason</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leaveRequests as $leave)
                    <tr>
                        <td>{{ $leave->employee?->name ?? 'N/A' }}</td>
                        <td>{{ $leave->leaveType?->name ?? 'N/A' }}</td>
                        <td>
                            {{ $leave->start_date->format('Y-m-d') }} - {{ $leave->end_date->format('Y-m-d') }}
                        </td>
                        <td>{{ $leave->days }}</td>
                        <td>
                            <span>
                                {{ ucfirst($leave->status) }}
                            </span>
                        </td>
                        <td>{{ Str::limit($leave->reason ?? '-', 50) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6">No leave records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
