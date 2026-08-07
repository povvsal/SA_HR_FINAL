@extends('layouts.app')

@section('header', 'Leave Requests')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-800">Leave Requests</h1>

    <div class="card p-6">
        <form method="GET" class="grid grid-cols-1 gap-4 sm:grid-cols-5">
            <div>
                <select name="employee_id" class="form-input">
                    <option value="">All Employees</option>
                    @foreach($employees ?? [] as $emp)
                        <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="status" class="form-input">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div>
                <select name="leave_type_id" class="form-input">
                    <option value="">All Types</option>
                    @foreach($leaveTypes as $type)
                        <option value="{{ $type->id }}" {{ request('leave_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2">
                <button type="submit" class="btn-secondary w-full">Apply Filters</button>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th class="table-th">Employee</th>
                        <th class="table-th">Type</th>
                        <th class="table-th">Period</th>
                        <th class="table-th">Days</th>
                        <th class="table-th">Status</th>
                        <th class="table-th text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaveRequests as $leave)
                        <tr>
                            <td class="table-td">{{ $leave->employee?->name ?? 'N/A' }}</td>
                            <td class="table-td">{{ $leave->leaveType?->name ?? 'N/A' }}</td>
                            <td class="table-td">{{ $leave->start_date->format('M d') }} - {{ $leave->end_date->format('M d') }}</td>
                            <td class="table-td">{{ $leave->days }}</td>
                            <td class="table-td">
                                <span class="status-badge
                                    @if($leave->status == 'approved') bg-success-100 text-success-800
                                    @elseif($leave->status == 'rejected') bg-danger-100 text-danger-800
                                    @elseif($leave->status == 'pending') bg-warning-100 text-warning-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($leave->status) }}
                                </span>
                            </td>
                            <td class="table-td text-right">
                                <a href="{{ route('leave.approvals.show', $leave->id) }}" class="text-sm text-primary-600 hover:underline">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="table-td text-center text-gray-500">No leave requests found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $leaveRequests->links() }}
    </div>
</div>
@endsection
