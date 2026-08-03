@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Admin Dashboard</h1>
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

        <div accesskey="">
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
                        <dt>Attendance Today</dt>
                        <dd>{{ $total_attendance_today }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div accesskey="">
            <div>
                <div>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-2.21 0-4.21.57-6 1.5V6a6 6 0 016-6 6 6 6 0 016 6v1.5c-1.79-.93-3.79-1.5-6-1.5z"></path>
                    </svg>
                </div>
                <div>
                    <dl>
                        <dt>Payroll (This Month)</dt>
                        <dd>${{ number_format($total_payroll_month, 2) }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div>
        <div>
            <div>
                <h3>Recent Leave Requests</h3>
            </div>
            <div>
                @php
                    $recentLeaves = \App\Models\LeaveRequest::with(['employee', 'leaveType'])
                        ->orderBy('created_at', 'desc')
                        ->limit(5)
                        ->get();
                @endphp

                @if($recentLeaves->isEmpty())
                    <p>No recent leave requests.</p>
                @else
                    <div>
                        @foreach($recentLeaves as $leave)
                            <div>
                                <div>
                                    <p>{{ $leave->employee?->name ?? 'Unknown' }}</p>
                                    <p>{{ $leave->leaveType?->name ?? 'Unknown' }} - {{ $leave->start_date->format('M d') }} to {{ $leave->end_date->format('M d') }}</p>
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

        <div>
            <div>
                <h3>Recent Employees</h3>
            </div>
            <div>
                @if($recent_employees->isEmpty())
                    <p>No recent employees.</p>
                @else
                    <div>
                        @foreach($recent_employees as $employee)
                            <div>
                                @if($employee->photo)
                                    <img src="{{ asset('storage/' . $employee->photo) }}" alt="{{ $employee->name }}">
                                @else
                                    <div>
                                        <span>{{ substr($employee->name, 0, 1) }}</span>
                                    </div>
                                @endif
                                <div>
                                    <p>{{ $employee->name }}</p>
                                    <p>{{ $employee->position?->title ?? 'N/A' }} - {{ $employee->department?->name ?? 'N/A' }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
