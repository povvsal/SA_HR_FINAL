@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>HR Dashboard</h1>
        <div>
            {{ now()->format('l, F j, Y') }}
        </div>
    </div>

    <div>
        <div>
            <div>
                <div>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a1 1 0 011 0L20 7v10a1 1 0 01-.5 1l-8 4a1 1 0 01-1 0L4.5 18a1 1 0 01-.5-1V7l3.5-2.646z"></path>
                    </svg>
                </div>
                <div>
                    <dl>
                        <dt>Total Employees</dt>
                        <dd>{{ $total_employees }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div>
            <div>
                <div>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14m14 0h2m-2 0h-5m9 0v-5a1 1 0 00-1-1H9a1 1 0 00-1 1v5m0 0h6m0 0v-5a1 1 0 011-1h2a1 1 0 011 1v5z"></path>
                    </svg>
                </div>
                <div>
                    <dl>
                        <dt>Departments</dt>
                        <dd>{{ $total_departments }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div>
            <div>
                <div>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <dl>
                        <dt>Pending Leaves</dt>
                        <dd>{{ $total_leave_pending }}</dd>
                    </dl>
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
                    <dl>
                        <dt>Attendance Today</dt>
                        <dd>{{ $attendance_today }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div>
        <div>
            <div>
                <h3>Pending Leave Approvals</h3>
            </div>
            <div>
                @if($recent_leaves->isEmpty())
                    <p>No pending leave requests.</p>
                @else
                    <div>
                        @foreach($recent_leaves as $leave)
                            <div>
                                <div>
                                    <p>{{ $leave->employee?->name ?? 'Unknown' }}</p>
                                    <p>{{ $leave->leaveType?->name ?? 'Unknown' }} - {{ $leave->start_date->format('M d') }} to {{ $leave->end_date->format('M d') }} ({{ $leave->days }} days)</p>
                                </div>
                                <span>
                                    {{ ucfirst($leave->status) }}
                                </span>
                            </div>
                        @endforeach
                        <a href="{{ route('leave.approvals.index') }}">View all pending leaves</a>
                    </div>
                @endif
            </div>
        </div>

        <div>
            <div>
                <h3>Departments Overview</h3>
            </div>
            <div>
                <div>
                    @foreach($departments as $dept)
                        <div>
                            <span>{{ $dept->name }}</span>
                            <span>{{ $dept->employees_count }} employees</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
