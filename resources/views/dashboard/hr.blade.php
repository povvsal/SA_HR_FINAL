@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">HR Dashboard</h1>
        <div class="text-sm text-gray-500">
            {{ now()->format('l, F j, Y') }}
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow p-6 border border-gray-200">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-full">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a1 1 0 011 0L20 7v10a1 1 0 01-.5 1l-8 4a1 1 0 01-1 0L4.5 18a1 1 0 01-.5-1V7l3.5-2.646z"></path>
                    </svg>
                </div>
                <div class="ml-4 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500">Total Employees</dt>
                        <dd class="text-2xl font-semibold text-gray-900">{{ $total_employees }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border border-gray-200">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-full">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14m14 0h2m-2 0h-5m9 0v-5a1 1 0 00-1-1H9a1 1 0 00-1 1v5m0 0h6m0 0v-5a1 1 0 011-1h2a1 1 0 011 1v5z"></path>
                    </svg>
                </div>
                <div class="ml-4 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500">Departments</dt>
                        <dd class="text-2xl font-semibold text-gray-900">{{ $total_departments }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border border-gray-200">
            <div class="flex items-center">
                <div class="p-3 bg-yellow-100 rounded-full">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500">Pending Leaves</dt>
                        <dd class="text-2xl font-semibold text-gray-900">{{ $total_leave_pending }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border border-gray-200">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-full">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-2.21 0-4.21.57-6 1.5V6a6 6 0 016-6 6 6 6 0 016 6v1.5c-1.79-.93-3.79-1.5-6-1.5z"></path>
                    </svg>
                </div>
                <div class="ml-4 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500">Attendance Today</dt>
                        <dd class="text-2xl font-semibold text-gray-900">{{ $attendance_today }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow border border-gray-200">
            <div class="px-6 py-4 border-b">
                <h3 class="text-lg font-semibold text-gray-900">Pending Leave Approvals</h3>
            </div>
            <div class="p-6">
                @if($recent_leaves->isEmpty())
                    <p class="text-sm text-gray-500">No pending leave requests.</p>
                @else
                    <div class="space-y-3">
                        @foreach($recent_leaves as $leave)
                            <div class="flex items-center justify-between p-3 border rounded-lg">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $leave->employee?->name ?? 'Unknown' }}</p>
                                    <p class="text-sm text-gray-500">{{ $leave->leaveType?->name ?? 'Unknown' }} - {{ $leave->start_date->format('M d') }} to {{ $leave->end_date->format('M d') }} ({{ $leave->days }} days)</p>
                                </div>
                                <span class="px-2 py-1 text-xs font-medium rounded-full {{ $leave->getStatusBadgeClass() }}">
                                    {{ ucfirst($leave->status) }}
                                </span>
                            </div>
                        @endforeach
                        <a href="{{ route('leave.approvals.index') }}" class="text-sm text-blue-600 hover:text-blue-500">View all pending leaves</a>
                    </div>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-lg shadow border border-gray-200">
            <div class="px-6 py-4 border-b">
                <h3 class="text-lg font-semibold text-gray-900">Departments Overview</h3>
            </div>
            <div class="p-6">
                <div class="space-y-3">
                    @foreach($departments as $dept)
                        <div class="flex items-center justify-between">
                            <span class="text-gray-700">{{ $dept->name }}</span>
                            <span class="text-sm text-gray-500">{{ $dept->employees_count }} employees</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
