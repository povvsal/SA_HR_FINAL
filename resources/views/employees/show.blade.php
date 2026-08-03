@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Employee Profile</h1>
        <div>
            <a href="{{ route('employees.edit', $employee->id) }}"> Edit
            </a>
            <a href="{{ route('employees.index') }}"> Back to List
            </a>
        </div>
    </div>

    <div>
        <div>
            @if($employee->photo)
                <img src="{{ asset('storage/' . $employee->photo) }}" alt="Profile">
            @else
                <div>
                    <span>{{ substr($employee->name, 0, 1) }}</span>
                </div>
            @endif
            <h2>{{ $employee->name }}</h2>
            <p>{{ $employee->position?->title ?? 'N/A' }}</p>
            <p>{{ $employee->department?->name ?? 'N/A' }}</p>

            <form method="POST" action="{{ route('employees.reset-password', $employee->id) }}">
                @csrf
                <div>
                    <input type="password" name="password" required placeholder="New password">
                    <input type="password" name="password_confirmation" required placeholder="Confirm">
                </div>
                <button type="submit"> Reset Password
                </button>
            </form>
        </div>

        <div>
            <div>
                <h3>Personal Information</h3>
                <div>
                    <div>
                        <label>Full Name</label>
                        <p>{{ $employee->name }}</p>
                    </div>
                    <div>
                        <label>Email</label>
                        <p>{{ $employee->email }}</p>
                    </div>
                    <div>
                        <label>Employee ID</label>
                        <p>{{ $employee->employee_id }}</p>
                    </div>
                    <div>
                        <label>Role</label>
                        <p>{{ ucfirst($employee->role) }}</p>
                    </div>
                    <div>
                        <label>Phone</label>
                        <p>{{ $employee->phone ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label>Date of Birth</label>
                        <p>{{ $employee->date_of_birth?->format('Y-m-d') ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label>Gender</label>
                        <p>{{ ucfirst($employee->gender ?? 'N/A') }}</p>
                    </div>
                    <div>
                        <label>Hire Date</label>
                        <p>{{ $employee->hire_date?->format('Y-m-d') ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label>Address</label>
                        <p>{{ $employee->address ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label>Employment Status</label>
                        <p>{{ ucfirst($employee->employment_status) }}</p>
                    </div>
                    <div>
                        <label>Base Salary</label>
                        <p>${{ number_format($employee->base_salary, 2) }}</p>
                    </div>
                </div>
            </div>

            <div>
                <h3>Leave Balance ({{ now()->year }})</h3>
                @if($currentLeaveBalance->isEmpty())
                    <p>No leave balance records.</p>
                @else
                    <table>
                        <thead>
                            <tr>
                                <th>Leave Type</th>
                                <th>Total</th>
                                <th>Used</th>
                                <th>Remaining</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($currentLeaveBalance as $balance)
                                <tr>
                                    <td>{{ $balance->leaveType->name }}</td>
                                    <td>{{ $balance->total_days }}</td>
                                    <td>{{ $balance->used_days }}</td>
                                    <td>{{ $balance->remaining_days }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            <div>
                <h3>Recent Attendance</h3>
                @if($recentAttendance->isEmpty())
                    <p>No attendance records.</p>
                @else
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th>Worked</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentAttendance as $att)
                                <tr>
                                    <td>{{ $att->date->format('Y-m-d') }}</td>
                                    <td>{{ $att->check_in?->format('H:i') ?? 'N/A' }}</td>
                                    <td>{{ $att->check_out?->format('H:i') ?? 'N/A' }}</td>
                                    <td>{{ $att->worked_hours }} hrs</td>
                                    <td>
                                        <span>
                                            {{ ucfirst($att->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            <div>
                <h3>Payroll History</h3>
                @if($employee->payrolls->isEmpty())
                    <p>No payroll records.</p>
                @else
                    <table>
                        <thead>
                            <tr>
                                <th>Period</th>
                                <th>Net Salary</th>
                                <th>Status</th>
                                <th>Payslip</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($employee->payrolls as $payroll)
                                <tr>
                                    <td>{{ $payroll->month }}/{{ $payroll->year }}</td>
                                    <td>${{ number_format($payroll->net_salary, 2) }}</td>
                                    <td>
                                        <span>
                                            {{ ucfirst($payroll->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($payroll->payslip)
                                            <a href="{{ route('payroll.pdf', $payroll->id) }}" target="_blank">View PDF</a>
                                        @else
                                            <span>N/A</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
