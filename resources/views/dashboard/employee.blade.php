@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Employee Dashboard</h1>
        <div>
            {{ now()->format('l, F j, Y') }}
        </div>
    </div>

    @if($user->photo)
        @php $photoUrl = asset('storage/' . $user->photo); @endphp
    @else
        @php $photoUrl = null; @endphp
    @endif

    <div>
        <div>
            @if($photoUrl)
                <img src="{{ $photoUrl }}" alt="Profile">
            @else
                <div>
                    <span>{{ substr($user->name, 0, 1) }}</span>
                </div>
            @endif
            <div>
                <h2>{{ $user->name }}</h2>
                <p>{{ $user->position?->title ?? 'N/A' }} - {{ $user->department?->name ?? 'N/A' }}</p>
                <p>Employee ID: {{ $user->employee_id }}</p>
                <p>Joined: {{ $user->hire_date?->format('M d, Y') ?? 'N/A' }}</p>
            </div>
        </div>
    </div>

    <div>
        <div>
            <div>
                <div>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <dt>Attendance Status</dt>
                    <dd>
                        @if($attendance_today)
                            @if($attendance_today->check_out)
                                <span>Completed</span>
                            @else
                                <span>Checked in</span>
                            @endif
                        @else
                            <span>Not checked in</span>
                        @endif
                    </dd>
                </div>
            </div>
        </div>

        <div>
            <div>
                <div>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-2.21 0-4.21.57-6 1.5V6a6 6 0 016-6 6 6 6 0 016 6v1.5c-1.79-.93-3.79-1.5-6-1.5z"></path>
                    </svg>
                </div>
                <div>
                    <dt>This Month Work</dt>
                    <dd>{{ number_format($attendance_month->sum('worked_hours'), 1) }} hrs</dd>
                    <dd>{{ number_format($attendance_month->sum('overtime_hours'), 1) }} overtime hrs</dd>
                </div>
            </div>
        </div>

        <div>
            <div>
                <div>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-2.21 0-4.21.57-6 1.5V6a6 6 0 016-6v10l3 3z"></path>
                    </svg>
                </div>
                <div>
                    <dt>Leave Balance</dt>
                    <dd>
                        @php
                            $totalRemaining = $leave_balance->sum('remaining_days');
                        @endphp
                        {{ $totalRemaining }} days remaining
                    </dd>
                </div>
            </div>
        </div>
    </div>

    <div>
        <div>
            <div>
                <h3>Quick Actions</h3>
            </div>
            <div>
                @if($attendance_today && ! $attendance_today->check_in)
                    <form method="POST" action="{{ route('employee.attendance.check-in') }}">
                        @csrf
                        <button type="submit"> Check In
                        </button>
                    </form>
                @elseif($attendance_today && $attendance_today->check_in && ! $attendance_today->check_out)
                    <form method="POST" action="{{ route('employee.attendance.check-out') }}">
                        @csrf
                        <button type="submit"> Check Out
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('employee.attendance.check-in') }}">
                        @csrf
                        <button type="submit"
                            {{ $attendance_today && $attendance_today->check_out ? 'disabled' : '' }}> Check In
                        </button>
                    </form>
                @endif

                <a href="{{ route('employee.leaves.create') }}"> Apply Leave
                </a>

                <a href="{{ route('employee.attendance.my') }}"> View My Attendance
                </a>

                <a href="{{ route('employee.leaves.balance') }}"> My Leave Balance
                </a>
            </div>
        </div>

        <div>
            <div>
                <h3>My Leave Balance ({{ now()->year }})</h3>
            </div>
            <div>
                @if($leave_balance->isEmpty())
                    <p>No leave balance records.</p>
                @else
                    <div>
                        @foreach($leave_balance as $balance)
                            <div>
                                <span>{{ $balance->leaveType->name }}</span>
                                <div>
                                    <span>{{ $balance->remaining_days }} / {{ $balance->total_days }}</span>
                                    <span>remaining</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div>
        <div>
            <div>
                <h3>Recent Payroll</h3>
            </div>
            <div>
                @if($recent_payrolls->isEmpty())
                    <p>No payroll records.</p>
                @else
                    <div>
                        @foreach($recent_payrolls as $payroll)
                            <div>
                                <div>
                                    <p>{{ $payroll->month }}/{{ $payroll->year }}</p>
                                    <p>{{ number_format($payroll->net_salary, 2) }}</p>
                                </div>
                                <span>
                                    {{ ucfirst($payroll->status) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div>
            <div>
                <h3>Recent Leave Requests</h3>
            </div>
            <div>
                @if($recent_leaves->isEmpty())
                    <p>No recent leave requests.</p>
                @else
                    <div>
                        @foreach($recent_leaves as $leave)
                            <div>
                                <div>
                                    <p>{{ $leave->leaveType?->name ?? 'Unknown' }}</p>
                                    <p>{{ $leave->start_date->format('M d') }} to {{ $leave->end_date->format('M d') }} ({{ $leave->days }} days)</p>
                                </div>
                                <span>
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
        <div>
            <div>
                <h3>Latest Announcements</h3>
            </div>
            <div>
                @foreach($announcements as $announcement)
                    <div>
                        <h4>{{ $announcement->title }}</h4>
                        <p>{{ Str::limit($announcement->content, 150) }}</p>
                        <p>{{ $announcement->published_at?->format('M d, Y') ?? 'N/A' }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
