@extends('layouts.app')

@section('header', 'Leave Report')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Leave Report</h1>
        <a href="{{ route('attendance.index') }}" class="btn-secondary">Back</a>
    </div>

    <div class="card p-6">
        <form method="GET" class="grid grid-cols-1 gap-4 sm:grid-cols-6">
            <div>
                <select name="employee_id" class="form-input">
                    <option value="">All Employees</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                    @endforeach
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
            <div>
                <input type="number" name="year" placeholder="Year" value="{{ $year }}" class="form-input">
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
            <div class="sm:col-span-2">
                <button type="submit" class="btn-primary w-full">Generate Report</button>
            </div>
        </form>
    </div>

    <div class="card p-6">
        <h3 class="mb-4 text-lg font-semibold text-gray-800">Summary</h3>
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
            <div class="rounded-lg bg-gray-50 p-4 text-center">
                <p class="text-sm text-gray-500">Total</p>
                <p class="text-2xl font-bold text-gray-800">{{ $summary['total'] }}</p>
            </div>
            <div class="rounded-lg bg-green-50 p-4 text-center">
                <p class="text-sm text-gray-500">Approved</p>
                <p class="text-2xl font-bold text-success-600">{{ $summary['approved'] }}</p>
            </div>
            <div class="rounded-lg bg-red-50 p-4 text-center">
                <p class="text-sm text-gray-500">Rejected</p>
                <p class="text-2xl font-bold text-danger-600">{{ $summary['rejected'] }}</p>
            </div>
            <div class="rounded-lg bg-blue-50 p-4 text-center">
                <p class="text-sm text-gray-500">Total Days</p>
                <p class="text-2xl font-bold text-primary-600">{{ $summary['total_days'] }}</p>
            </div>
        </div>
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
                        <th class="table-th">Reason</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaveRequests as $leave)
                        <tr>
                            <td class="table-td">{{ $leave->employee?->name ?? 'N/A' }}</td>
                            <td class="table-td">{{ $leave->leaveType?->name ?? 'N/A' }}</td>
                            <td class="table-td">{{ $leave->start_date->format('Y-m-d') }} - {{ $leave->end_date->format('Y-m-d') }}</td>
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
                            <td class="table-td">{{ \Illuminate\Support\Str::limit($leave->reason ?? '-', 50) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="table-td text-center text-gray-500">No leave records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
