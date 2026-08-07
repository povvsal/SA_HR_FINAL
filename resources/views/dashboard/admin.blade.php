@extends('layouts.app')

@section('header', 'Admin Dashboard')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Admin Dashboard</h1>
            <p class="mt-1 text-sm text-gray-600">{{ now()->format('l, F j, Y') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <div class="card p-6">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-primary-100 text-primary-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a1 1 0 011 0L20 7v10a1 1 0 01-.5 1l-8 4a1 1 0 01-1 0L4.5 18a1 1 0 01-.5-1V7l3.5-2.646z"></path>
                    </svg>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Total Employees</dt>
                    <dd class="text-2xl font-bold text-gray-800">{{ $total_employees }}</dd>
                </div>
            </div>
        </div>

        <div class="card p-6">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-primary-100 text-primary-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14m14 0h2m-2 0h-5m9 0v-5a1 1 0 00-1-1H9a1 1 0 00-1 1v5m0 0h6m0 0v-5a1 1 0 011-1h2a1 1 0 011 1v5z"></path>
                    </svg>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Departments</dt>
                    <dd class="text-2xl font-bold text-gray-800">{{ $total_departments }}</dd>
                </div>
            </div>
        </div>

        <div class="card p-6">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-primary-100 text-primary-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Attendance Today</dt>
                    <dd class="text-2xl font-bold text-gray-800">{{ $total_attendance_today }}</dd>
                </div>
            </div>
        </div>

        <div class="card p-6">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-primary-100 text-primary-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-2.21 0-4.21.57-6 1.5V6a6 6 0 016-6 6 6 6 0 016 6v1.5c-1.79-.93-3.79-1.5-6-1.5z"></path>
                    </svg>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Payroll (This Month)</dt>
                    <dd class="text-2xl font-bold text-gray-800">${{ number_format($total_payroll_month, 2) }}</dd>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="card p-6">
            <h3 class="mb-4 text-lg font-semibold text-gray-800">Recent Leave Requests</h3>
            @php
                $recentLeaves = \App\Models\LeaveRequest::with(['employee', 'leaveType'])
                    ->orderBy('created_at', 'desc')
                    ->limit(5)
                    ->get();
            @endphp

            @if($recentLeaves->isEmpty())
                <p class="text-sm text-gray-500">No recent leave requests.</p>
            @else
                <div class="space-y-3">
                    @foreach($recentLeaves as $leave)
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-medium text-gray-800">{{ $leave->employee?->name ?? 'Unknown' }}</p>
                                <p class="text-sm text-gray-500">
                                    {{ $leave->leaveType?->name ?? 'Unknown' }} -
                                    {{ $leave->start_date->format('M d') }} to {{ $leave->end_date->format('M d') }}
                                </p>
                            </div>
                            <span class="status-badge
                                @if($leave->status == 'approved') bg-success-100 text-success-800
                                @elseif($leave->status == 'rejected') bg-danger-100 text-danger-800
                                @elseif($leave->status == 'pending') bg-warning-100 text-warning-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ ucfirst($leave->status) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="card p-6">
            <h3 class="mb-4 text-lg font-semibold text-gray-800">Recent Employees</h3>
            @if($recent_employees->isEmpty())
                <p class="text-sm text-gray-500">No recent employees.</p>
            @else
                <div class="space-y-3">
                    @foreach($recent_employees as $employee)
                        <div class="flex items-center gap-3">
                            <div class="avatar">
                                @if($employee->photo)
                                    <img src="{{ asset('storage/' . $employee->photo) }}" alt="{{ $employee->name }}" class="h-full w-full rounded-full object-cover">
                                @else
                                    <div class="flex h-full w-full items-center justify-center rounded-full bg-primary-600 text-white">{{ substr($employee->name, 0, 1) }}</div>
                                @endif
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">{{ $employee->name }}</p>
                                <p class="text-sm text-gray-500">
                                    {{ $employee->position?->title ?? 'N/A' }} - {{ $employee->department?->name ?? 'N/A' }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
