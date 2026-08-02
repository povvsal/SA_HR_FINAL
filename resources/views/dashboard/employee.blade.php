@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">Employee Dashboard</h1>
        <div class="text-sm text-gray-500">
            {{ now()->format('l, F j, Y') }}
        </div>
    </div>

    @if($user->photo)
        @php $photoUrl = asset('storage/' . $user->photo); @endphp
    @else
        @php $photoUrl = null; @endphp
    @endif

    <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
        <div class="flex items-center space-x-6">
            @if($photoUrl)
                <img src="{{ $photoUrl }}" alt="Profile" class="w-20 h-20 rounded-full object-cover">
            @else
                <div class="w-20 h-20 bg-gray-300 rounded-full flex items-center justify-center">
                    <span class="text-2xl font-medium text-gray-600">{{ substr($user->name, 0, 1) }}</span>
                </div>
            @endif
            <div>
                <h2 class="text-xl font-semibold text-gray-900">{{ $user->name }}</h2>
                <p class="text-gray-600">{{ $user->position?->title ?? 'N/A' }} - {{ $user->department?->name ?? 'N/A' }}</p>
                <p class="text-sm text-gray-500">Employee ID: {{ $user->employee_id }}</p>
                <p class="text-sm text-gray-500">Joined: {{ $user->hire_date?->format('M d, Y') ?? 'N/A' }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="bg-white rounded-lg shadow p-6 border border-gray-200">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-full">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <dt class="text-sm font-medium text-gray-500">Attendance Status</dt>
                    <dd class="text-lg font-semibold text-gray-900">
                        @if($attendance_today)
                            @if($attendance_today->check_out)
                                <span class="text-green-600">Completed</span>
                            @else
                                <span class="text-yellow-600">Checked in</span>
                            @endif
                        @else
                            <span class="text-red-600">Not checked in</span>
                        @endif
                    </dd>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border border-gray-200">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-full">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-2.21 0-4.21.57-6 1.5V6a6 6 0 016-6 6 6 6 0 016 6v1.5c-1.79-.93-3.79-1.5-6-1.5z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <dt class="text-sm font-medium text-gray-500">This Month Work</dt>
                    <dd class="text-lg font-semibold text-gray-900">{{ number_format($attendance_month->sum('worked_hours'), 1) }} hrs</dd>
                    <dd class="text-sm text-gray-500">{{ number_format($attendance_month->sum('overtime_hours'), 1) }} overtime hrs</dd>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border border-gray-200">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-full">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-2.21 0-4.21.57-6 1.5V6a6 6 0 016-6v10l3 3z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <dt class="text-sm font-medium text-gray-500">Leave Balance</dt>
                    <dd class="text-lg font-semibold text-gray-900">
                        @php
                            $totalRemaining = $leave_balance->sum('remaining_days');
                        @endphp
                        {{ $totalRemaining }} days remaining
                    </dd>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow border border-gray-200">
            <div class="px-6 py-4 border-b flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-900">Quick Actions</h3>
            </div>
            <div class="p-6 space-y-3">
                @if($attendance_today && ! $attendance_today->check_in)
                    <form method="POST" action="{{ route('employee.attendance.check-in') }}">
                        @csrf
                        <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700">
                            Check In
                        </button>
                    </form>
                @elseif($attendance_today && $attendance_today->check_in && ! $attendance_today->check_out)
                    <form method="POST" action="{{ route('employee.attendance.check-out') }}">
                        @csrf
                        <button type="submit" class="w-full bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700">
                            Check Out
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('employee.attendance.check-in') }}">
                        @csrf
                        <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700"
                            {{ $attendance_today && $attendance_today->check_out ? 'disabled' : '' }}>
                            Check In
                        </button>
                    </form>
                @endif

                <a href="{{ route('employee.leaves.create') }}" class="block w-full bg-purple-600 text-white py-2 px-4 rounded-md hover:bg-purple-700 text-center">
                    Apply Leave
                </a>

                <a href="{{ route('employee.attendance.my') }}" class="block w-full bg-gray-600 text-white py-2 px-4 rounded-md hover:bg-gray-700 text-center">
                    View My Attendance
                </a>

                <a href="{{ route('employee.leaves.balance') }}" class="block w-full bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700 text-center">
                    My Leave Balance
                </a>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow border border-gray-200">
            <div class="px-6 py-4 border-b">
                <h3 class="text-lg font-semibold text-gray-900">My Leave Balance ({{ now()->year }})</h3>
            </div>
            <div class="p-6">
                @if($leave_balance->isEmpty())
                    <p class="text-sm text-gray-500">No leave balance records.</p>
                @else
                    <div class="space-y-3">
                        @foreach($leave_balance as $balance)
                            <div class="flex justify-between items-center p-3 border rounded-lg">
                                <span class="font-medium">{{ $balance->leaveType->name }}</span>
                                <div class="text-right">
                                    <span class="text-lg font-semibold">{{ $balance->remaining_days }} / {{ $balance->total_days }}</span>
                                    <span class="text-xs text-gray-500 block">remaining</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow border border-gray-200">
            <div class="px-6 py-4 border-b">
                <h3 class="text-lg font-semibold text-gray-900">Recent Payroll</h3>
            </div>
            <div class="p-6">
                @if($recent_payrolls->isEmpty())
                    <p class="text-sm text-gray-500">No payroll records.</p>
                @else
                    <div class="space-y-3">
                        @foreach($recent_payrolls as $payroll)
                            <div class="flex justify-between items-center p-3 border rounded-lg">
                                <div>
                                    <p class="font-medium">{{ $payroll->month }}/{{ $payroll->year }}</p>
                                    <p class="text-sm text-gray-500">{{ number_format($payroll->net_salary, 2) }}</p>
                                </div>
                                <span class="px-2 py-1 text-xs font-medium rounded-full {{ $payroll->getStatusBadgeClass() }}">
                                    {{ ucfirst($payroll->status) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-lg shadow border border-gray-200">
            <div class="px-6 py-4 border-b">
                <h3 class="text-lg font-semibold text-gray-900">Recent Leave Requests</h3>
            </div>
            <div class="p-6">
                @if($recent_leaves->isEmpty())
                    <p class="text-sm text-gray-500">No recent leave requests.</p>
                @else
                    <div class="space-y-3">
                        @foreach($recent_leaves as $leave)
                            <div class="flex justify-between items-center p-3 border rounded-lg">
                                <div>
                                    <p class="font-medium">{{ $leave->leaveType?->name ?? 'Unknown' }}</p>
                                    <p class="text-sm text-gray-500">{{ $leave->start_date->format('M d') }} to {{ $leave->end_date->format('M d') }} ({{ $leave->days }} days)</p>
                                </div>
                                <span class="px-2 py-1 text-xs font-medium rounded-full {{ $leave->getStatusBadgeClass() }}">
                                    {{ ucfirst($leave->status) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if(! $announcements->isEmpty())
        <div class="bg-white rounded-lg shadow border border-gray-200">
            <div class="px-6 py-4 border-b">
                <h3 class="text-lg font-semibold text-gray-900">Latest Announcements</h3>
            </div>
            <div class="p-6">
                @foreach($announcements as $announcement)
                    <div class="mb-4 last:mb-0">
                        <h4 class="font-medium text-gray-900">{{ $announcement->title }}</h4>
                        <p class="text-sm text-gray-500 mt-1">{{ Str::limit($announcement->content, 150) }}</p>
                        <p class="text-xs text-gray-400 mt-1">{{ $announcement->published_at?->format('M d, Y') ?? 'N/A' }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
