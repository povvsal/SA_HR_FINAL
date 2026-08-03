@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Leave Request #{{ $leaveRequest->id }}</h1>
        <a href="{{ route('leave.approvals.index') }}">Back</a>
    </div>

    <div>
        <div>
            <h3>Request Details</h3>
            <span>
                {{ ucfirst($leaveRequest->status) }}
            </span>
        </div>

        <div>
            <div>
                <label>Employee</label>
                <p>{{ $leaveRequest->employee?->name ?? 'N/A' }}</p>
            </div>
            <div>
                <label>Leave Type</label>
                <p>{{ $leaveRequest->leaveType?->name ?? 'N/A' }}</p>
            </div>
            <div>
                <label>Start Date</label>
                <p>{{ $leaveRequest->start_date->format('Y-m-d') }}</p>
            </div>
            <div>
                <label>End Date</label>
                <p>{{ $leaveRequest->end_date->format('Y-m-d') }}</p>
            </div>
            <div>
                <label>Days</label>
                <p>{{ $leaveRequest->days }} day(s)</p>
            </div>
            <div>
                <label>Submitted</label>
                <p>{{ $leaveRequest->created_at->format('Y-m-d H:i') }}</p>
            </div>

            @if($leaveRequest->reason)
                <div>
                    <label>Reason</label>
                    <p>{{ $leaveRequest->reason }}</p>
                </div>
            @endif

            @if($leaveRequest->approved_by)
                <div>
                    <label>Approved By</label>
                    <p>{{ $leaveRequest->approver?->name ?? 'N/A' }}</p>
                </div>
                <div>
                    <label>Approved At</label>
                    <p>{{ $leaveRequest->approved_at?->format('Y-m-d H:i') ?? 'N/A' }}</p>
                </div>
            @endif

            @if($leaveRequest->rejection_reason)
                <div>
                    <label>Rejection Reason</label>
                    <p>{{ $leaveRequest->rejection_reason }}</p>
                </div>
            @endif
        </div>
    </div>

    @if($leaveRequest->status === 'pending')
        <div>
            <h3>Action</h3>
            <form method="POST" action="{{ route('leave.approve', $leaveRequest->id) }}">
                @csrf
                <button type="submit"> Approve Leave
                </button>
            </form>

            <form method="POST" action="{{ route('leave.reject', $leaveRequest->id) }}">
                @csrf
                <div>
                    <label>Rejection Reason</label>
                    <textarea name="rejection_reason" required rows="3"></textarea>
                </div>
                <button type="submit"> Reject Leave
                </button>
            </form>
        </div>
    @endif

    @if(in_array($leaveRequest->status, ['pending', 'approved']))
        <div>
            <form method="POST" action="{{ route('leave.cancel', $leaveRequest->id) }}"
                onsubmit="return confirm('Are you sure you want to cancel this leave request?')">
                @csrf
                <button type="submit"> Cancel Leave Request
                </button>
            </form>
        </div>
    @endif
</div>
@endsection
