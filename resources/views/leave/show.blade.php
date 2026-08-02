@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">Leave Request #{{ $leaveRequest->id }}</h1>
        <a href="{{ route('leave.approvals.index') }}" class="text-gray-600 hover:text-gray-900">Back</a>
    </div>

    <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
        <div class="flex justify-between items-start">
            <h3 class="text-lg font-semibold text-gray-900">Request Details</h3>
            <span class="px-3 py-1 text-sm font-medium rounded-full {{ $leaveRequest->getStatusBadgeClass() }}">
                {{ ucfirst($leaveRequest->status) }}
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
            <div>
                <label class="text-sm font-medium text-gray-500">Employee</label>
                <p class="text-gray-900">{{ $leaveRequest->employee?->name ?? 'N/A' }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Leave Type</label>
                <p class="text-gray-900">{{ $leaveRequest->leaveType?->name ?? 'N/A' }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Start Date</label>
                <p class="text-gray-900">{{ $leaveRequest->start_date->format('Y-m-d') }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">End Date</label>
                <p class="text-gray-900">{{ $leaveRequest->end_date->format('Y-m-d') }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Days</label>
                <p class="text-gray-900">{{ $leaveRequest->days }} day(s)</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Submitted</label>
                <p class="text-gray-900">{{ $leaveRequest->created_at->format('Y-m-d H:i') }}</p>
            </div>

            @if($leaveRequest->reason)
                <div class="md:col-span-2">
                    <label class="text-sm font-medium text-gray-500">Reason</label>
                    <p class="text-gray-900">{{ $leaveRequest->reason }}</p>
                </div>
            @endif

            @if($leaveRequest->approved_by)
                <div>
                    <label class="text-sm font-medium text-gray-500">Approved By</label>
                    <p class="text-gray-900">{{ $leaveRequest->approver?->name ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500">Approved At</label>
                    <p class="text-gray-900">{{ $leaveRequest->approved_at?->format('Y-m-d H:i') ?? 'N/A' }}</p>
                </div>
            @endif

            @if($leaveRequest->rejection_reason)
                <div class="md:col-span-2">
                    <label class="text-sm font-medium text-gray-500 text-red-600">Rejection Reason</label>
                    <p class="text-red-900">{{ $leaveRequest->rejection_reason }}</p>
                </div>
            @endif
        </div>
    </div>

    @if($leaveRequest->status === 'pending')
        <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Action</h3>
            <form method="POST" action="{{ route('leave.approve', $leaveRequest->id) }}" class="mb-4">
                @csrf
                <button type="submit"
                    class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                    Approve Leave
                </button>
            </form>

            <form method="POST" action="{{ route('leave.reject', $leaveRequest->id) }}">
                @csrf
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Rejection Reason</label>
                    <textarea name="rejection_reason" required rows="3"
                        class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>
                <button type="submit"
                    class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">
                    Reject Leave
                </button>
            </form>
        </div>
    @endif

    @if(in_array($leaveRequest->status, ['pending', 'approved']))
        <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
            <form method="POST" action="{{ route('leave.cancel', $leaveRequest->id) }}"
                onsubmit="return confirm('Are you sure you want to cancel this leave request?')">
                @csrf
                <button type="submit"
                    class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700">
                    Cancel Leave Request
                </button>
            </form>
        </div>
    @endif
</div>
@endsection
