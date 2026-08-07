@extends('layouts.app')

@section('header', 'Employee Dashboard')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Employee Dashboard</h1>
        <p class="mt-1 text-sm text-gray-600">{{ now()->format('l, F j, Y') }}</p>
    </div>

    @php
        $user = auth()->user();
        $photoUrl = $user->photo ? asset('storage/' . $user->photo) : null;
    @endphp

    <div class="card p-6">
        <div class="flex items-center gap-6">
            <div class="avatar-lg">
                @if($photoUrl)
                    <img src="{{ $photoUrl }}" alt="Profile" class="h-full w-full rounded-full object-cover">
                @else
                    <div class="flex h-full w-full items-center justify-center rounded-full bg-primary-600 text-white">{{ substr($user->name, 0, 1) }}</div>
                @endif
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-800">{{ $user->name }}</h2>
                <p class="text-gray-600">{{ $user->position?->title ?? 'N/A' }} - {{ $user->department?->name ?? 'N/A' }}</p>
                <p class="text-sm text-gray-500">Employee ID: {{ $user->employee_id }} | Joined: {{ $user->hire_date?->format('M d, Y') ?? 'N/A' }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <div class="card p-6">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-primary-100 text-primary-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Attendance Status</dt>
                    <dd class="text-lg font-bold text-gray-800">
                        @if($attendance_today)
                            @if($attendance_today->check_out)
                                <span class="text-success-600">Completed</span>
                            @else
                                <span class="text-primary-600">Checked in</span>
                            @endif
                        @else
                            <span class="text-gray-500">Not checked in</span>
                        @endif
                    </dd>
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
                    <dt class="text-sm font-medium text-gray-500">This Month Work</dt>
                    <dd class="text-lg font-bold text-gray-800">{{ number_format($attendance_month->sum('worked_hours'), 1) }} hrs</dd>
                    <dd class="text-sm text-gray-500">{{ number_format($attendance_month->sum('overtime_hours'), 1) }} overtime hrs</dd>
                </div>
            </div>
        </div>

        <div class="card p-6">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-primary-100 text-primary-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-2.21 0-4.21.57-6 1.5V6a6 6 0 016-6v10l3 3z"></path>
                    </svg>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Leave Balance</dt>
                    <dd class="text-lg font-bold text-gray-800">
                        @php $totalRemaining = $leave_balance->sum('remaining_days'); @endphp
                        {{ $totalRemaining }} days remaining
                    </dd>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="card p-6">
            <h3 class="mb-4 text-lg font-semibold text-gray-800">Quick Actions</h3>
            <div class="space-y-3">
                @if($attendance_today && ! $attendance_today->check_in)
                    <form method="POST" action="{{ route('employee.attendance.check-in') }}">
                        @csrf
                        <button type="submit" class="btn-primary w-full">Check In</button>
                    </form>
                @elseif($attendance_today && $attendance_today->check_in && ! $attendance_today->check_out)
                    <form method="POST" action="{{ route('employee.attendance.check-out') }}">
                        @csrf
                        <button type="submit" class="btn-primary w-full">Check Out</button>
                    </form>
                @else
                    <form method="POST" action="{{ route('employee.attendance.check-in') }}">
                        @csrf
                        <button type="submit" class="btn-primary w-full"
                            {{ $attendance_today && $attendance_today->check_out ? 'disabled' : '' }}>Check In</button>
                    </form>
                @endif

                <a href="{{ route('employee.leaves.create') }}" class="btn-secondary w-full">Apply Leave</a>
                <a href="{{ route('employee.attendance.my') }}" class="btn-secondary w-full">View My Attendance</a>
                <a href="{{ route('employee.leaves.balance') }}" class="btn-secondary w-full">My Leave Balance</a>
            </div>
        </div>

        <div class="card p-6">
            <h3 class="mb-4 text-lg font-semibold text-gray-800">My Leave Balance ({{ now()->year }})</h3>
            @if($leave_balance->isEmpty())
                <p class="text-sm text-gray-500">No leave balance records.</p>
            @else
                <div class="space-y-3">
                    @foreach($leave_balance as $balance)
                        <div class="flex items-center justify-between">
                            <span class="font-medium text-gray-800">{{ $balance->leaveType->name }}</span>
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-medium text-gray-800">{{ $balance->remaining_days }} / {{ $balance->total_days }}</span>
                                <span class="text-xs text-gray-500">remaining</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    @if(! $announcements->isEmpty())
        <div class="card p-6">
            <h3 class="mb-4 text-lg font-semibold text-gray-800">Latest Announcements</h3>
            <div class="space-y-4">
                @foreach($announcements as $announcement)
                    <div class="border-b border-gray-100 pb-4 last:border-0 last:pb-0">
                        <h4 class="font-medium text-gray-800">{{ $announcement->title }}</h4>
                        <p class="mt-1 text-sm text-gray-600">{{ Str::limit($announcement->content, 150) }}</p>
                        <p class="mt-1 text-xs text-gray-400">{{ $announcement->published_at?->format('M d, Y') ?? 'N/A' }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
