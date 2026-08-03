@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>My Leave Requests</h1>
        <a href="{{ route('employee.leaves.create') }}"> Apply Leave
        </a>
    </div>

    <div>
        <form method="GET">
            <select name="status">
                <option value="">All Statuses</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
            <button type="submit">Filter</button>
        </form>
    </div>

    <div>
        <table>
            <thead>
                <tr>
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
                            <a href="{{ route('employee.leaves.show', $leave->id) }}">View</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">No leave requests found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
