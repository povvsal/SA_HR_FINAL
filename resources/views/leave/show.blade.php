@extends('layouts.app')

@section('header', 'Leave Request')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Leave Request #{{ $leaveRequest->id }}</h1>
        <a href="{{ route('leave.approvals.index') }}" class="btn-secondary">Back</a>
    </div>

    <div class="card p-6">
        <div class="mb-6 flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-800">Request Details</h3>
            <span class="status-badge
                @if($leaveRequest->status == 'approved') bg-success-100 text-success-800
                @elseif($leaveRequest->status == 'rejected') bg-danger-100 text-danger-800
                @elseif($leaveRequest->status == 'pending') bg-warning-100 text-warning-800
                @else bg-gray-100 text-gray-800 @endif">
                {{ ucfirst($leaveRequest->status) }}
            </span>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <label class="form-label">Employee</label>
                <p class="text-gray-800">{{ $leaveRequest->employee?->name ?? 'N/A' }}</p>
            </div>
            <div>
                <label class="form-label">Leave Type</label>
                <p class="text-gray-800">{{ $leaveRequest->leaveType?->name ?? 'N/A' }}</p>
            </div>
            <div>
                <label class="form-label">Start Date</label>
                <p class="text-gray-800">{{ $leaveRequest->start_date->format('Y-m-d') }}</p>
            </div>
            <div>
                <label class="form-label">End Date</label>
                <p class="text-gray-800">{{ $leaveRequest->end_date->format('Y-m-d') }}</p>
            </div>
            <div>
                <label class="form-label">Days</label>
                <p class="text-gray-800">{{ $leaveRequest->days }} day(s)</p>
            </div>
            <div>
                <label class="form-label">Submitted</label>
                <p class="text-gray-800">{{ $leaveRequest->created_at->format('Y-m-d H:i') }}</p>
            </div>

            @if($leaveRequest->reason)
                <div class="sm:col-span-2">
                    <label class="form-label">Reason</label>
                    <p class="text-gray-800">{{ $leaveRequest->reason }}</p>
                </div>
            @endif

            @if($leaveRequest->approved_by)
                <div>
                    <label class="form-label">Approved By</label>
                    <p class="text-gray-800">{{ $leaveRequest->approver?->name ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="form-label">Approved At</label>
                    <p class="text-gray-800">{{ $leaveRequest->approved_at?->format('Y-m-d H:i') ?? 'N/A' }}</p>
                </div>
            @endif

            @if($leaveRequest->rejection_reason)
                <div class="sm:col-span-2">
                    <label class="form-label text-danger-700">Rejection Reason</label>
                    <p class="text-gray-800">{{ $leaveRequest->rejection_reason }}</p>
                </div>
            @endif
        </div>
    </div>

    @if($leaveRequest->status === 'pending')
        <div class="card p-6">
            <h3 class="mb-4 text-lg font-semibold text-gray-800">Action</h3>
            <div class="space-y-4">
                <form method="POST" action="{{ route('leave.approve', $leaveRequest->id) }}">
                    @csrf
                    <button type="submit" class="btn-primary w-full">Approve Leave</button>
                </form>

                <form method="POST" action="{{ route('leave.reject', $leaveRequest->id) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Rejection Reason</label>
                        <textarea name="rejection_reason" required rows="3" class="form-input @error('rejection_reason') border-danger-500 @enderror"></textarea>
                    </div>
                    <button type="submit" class="btn-danger w-full">Reject Leave</button>
                </form>
            </div>
        </div>
    @endif

    @if(in_array($leaveRequest->status, ['pending', 'approved']))
        <div class="flex justify-end">
            <form method="POST" action="{{ route('leave.cancel', $leaveRequest->id) }}"
                onsubmit="return confirm('Are you sure you want to cancel this leave request?')">
                @csrf
                <button type="submit" class="btn-secondary">Cancel Leave Request</button>
            </form>
        </div>
    @endif
</div>
@endsection
