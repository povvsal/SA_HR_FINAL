@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Leave Requests</h1>
    </div>

    <div>
        <form method="GET">
            <select name="employee_id">
                <option value="">All Employees</option>
                @foreach($employees ?? [] as $emp)
                    <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                @endforeach
            </select>
            <select name="status">
                <option value="">All Statuses</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
            <select name="leave_type_id">
                <option value="">All Types</option>
                @foreach($leaveTypes as $type)
                    <option value="{{ $type->id }}" {{ request('leave_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                @endforeach
            </select>
            <button type="submit"> Filter
            </button>
        </form>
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
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leaveRequests as $leave)
                    <tr>
                        <td>{{ $leave->employee?->name ?? 'N/A' }}</td>
                        <td>{{ $leave->leaveType?->name ?? 'N/A' }}</td>
                        <td>
                            {{ $leave->start_date->format('M d') }} - {{ $leave->end_date->format('M d') }}
                        </td>
                        <td>{{ $leave->days }}</td>
                        <td>
                            <span>
                                {{ ucfirst($leave->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('leave.approvals.show', $leave->id) }}">View</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">No leave requests found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $leaveRequests->links() }}
</div>
@endsection
