@extends('layouts.app')

@section('header', 'Employee Profile')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Employee Profile</h1>
        <div class="flex gap-3">
            <a href="{{ route('employees.edit', $employee->id) }}" class="btn-secondary">Edit</a>
            <a href="{{ route('employees.index') }}" class="btn-secondary">Back to List</a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="card p-6 text-center">
            <div class="avatar-lg mx-auto mb-4">
                @if($employee->photo)
                    <img src="{{ asset('storage/' . $employee->photo) }}" alt="Profile" class="h-full w-full rounded-full object-cover">
                @else
                    <div class="flex h-full w-full items-center justify-center rounded-full bg-primary-600 text-white">{{ substr($employee->name, 0, 1) }}</div>
                @endif
            </div>
            <h2 class="text-xl font-bold text-gray-800">{{ $employee->name }}</h2>
            <p class="text-gray-600">{{ $employee->position?->title ?? 'N/A' }}</p>
            <p class="text-sm text-gray-500">{{ $employee->department?->name ?? 'N/A' }}</p>

            <form method="POST" action="{{ route('employees.reset-password', $employee->id) }}" class="mt-4">
                @csrf
                <div class="mb-3">
                    <input type="password" name="password" required placeholder="New password" class="form-input">
                    @error('password') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div class="mb-3">
                    <input type="password" name="password_confirmation" required placeholder="Confirm" class="form-input">
                </div>
                <button type="submit" class="btn-danger w-full">Reset Password</button>
            </form>
        </div>

        <div class="lg:col-span-2 space-y-6">
            <div class="card p-6">
                <h3 class="mb-4 text-lg font-semibold text-gray-800">Personal Information</h3>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="form-label">Full Name</label>
                        <p class="text-gray-800">{{ $employee->name }}</p>
                    </div>
                    <div>
                        <label class="form-label">Email</label>
                        <p class="text-gray-800">{{ $employee->email }}</p>
                    </div>
                    <div>
                        <label class="form-label">Employee ID</label>
                        <p class="text-gray-800">{{ $employee->employee_id }}</p>
                    </div>
                    <div>
                        <label class="form-label">Role</label>
                        <p class="text-gray-800">{{ ucfirst($employee->role) }}</p>
                    </div>
                    <div>
                        <label class="form-label">Phone</label>
                        <p class="text-gray-800">{{ $employee->phone ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="form-label">Date of Birth</label>
                        <p class="text-gray-800">{{ $employee->date_of_birth?->format('Y-m-d') ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="form-label">Gender</label>
                        <p class="text-gray-800">{{ ucfirst($employee->gender ?? 'N/A') }}</p>
                    </div>
                    <div>
                        <label class="form-label">Hire Date</label>
                        <p class="text-gray-800">{{ $employee->hire_date?->format('Y-m-d') ?? 'N/A' }}</p>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="form-label">Address</label>
                        <p class="text-gray-800">{{ $employee->address ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="form-label">Employment Status</label>
                        <p class="text-gray-800">{{ ucfirst($employee->employment_status) }}</p>
                    </div>
                    <div>
                        <label class="form-label">Base Salary</label>
                        <p class="text-gray-800">${{ number_format($employee->base_salary, 2) }}</p>
                    </div>
                </div>
            </div>

            <div class="card p-6">
                <h3 class="mb-4 text-lg font-semibold text-gray-800">Leave Balance ({{ now()->year }})</h3>
                @if($currentLeaveBalance->isEmpty())
                    <p class="text-sm text-gray-500">No leave balance records.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="table-th">Leave Type</th>
                                    <th class="table-th">Total</th>
                                    <th class="table-th">Used</th>
                                    <th class="table-th">Remaining</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($currentLeaveBalance as $balance)
                                    <tr>
                                        <td class="table-td">{{ $balance->leaveType->name }}</td>
                                        <td class="table-td">{{ $balance->total_days }}</td>
                                        <td class="table-td">{{ $balance->used_days }}</td>
                                        <td class="table-td">{{ $balance->remaining_days }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div class="card p-6">
                <h3 class="mb-4 text-lg font-semibold text-gray-800">Recent Attendance</h3>
                @if($recentAttendance->isEmpty())
                    <p class="text-sm text-gray-500">No attendance records.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="table-th">Date</th>
                                    <th class="table-th">Check In</th>
                                    <th class="table-th">Check Out</th>
                                    <th class="table-th">Worked</th>
                                    <th class="table-th">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentAttendance as $att)
                                    <tr>
                                        <td class="table-td">{{ $att->date->format('Y-m-d') }}</td>
                                        <td class="table-td">{{ $att->check_in?->format('H:i') ?? 'N/A' }}</td>
                                        <td class="table-td">{{ $att->check_out?->format('H:i') ?? 'N/A' }}</td>
                                        <td class="table-td">{{ $att->worked_hours }} hrs</td>
                                        <td class="table-td">
                                            <span class="status-badge
                                                @if($att->status == 'present') bg-success-100 text-success-800
                                                @elseif($att->status == 'absent') bg-danger-100 text-danger-800
                                                @else bg-warning-100 text-warning-800 @endif">
                                                {{ ucfirst($att->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div class="card p-6">
                <h3 class="mb-4 text-lg font-semibold text-gray-800">Payroll History</h3>
                @if($employee->payrolls->isEmpty())
                    <p class="text-sm text-gray-500">No payroll records.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="table-th">Period</th>
                                    <th class="table-th">Net Salary</th>
                                    <th class="table-th">Status</th>
                                    <th class="table-th">Payslip</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($employee->payrolls as $payroll)
                                    <tr>
                                        <td class="table-td">{{ $payroll->month }}/{{ $payroll->year }}</td>
                                        <td class="table-td">${{ number_format($payroll->net_salary, 2) }}</td>
                                        <td class="table-td">
                                            <span class="status-badge
                                                @if($payroll->status == 'paid') bg-success-100 text-success-800
                                                @elseif($payroll->status == 'pending') bg-warning-100 text-warning-800
                                                @else bg-gray-100 text-gray-800 @endif">
                                                {{ ucfirst($payroll->status) }}
                                            </span>
                                        </td>
                                        <td class="table-td">
                                            @if($payroll->payslip)
                                                <a href="{{ route('payroll.pdf', $payroll->id) }}" target="_blank" class="text-sm text-primary-600 hover:underline">View PDF</a>
                                            @else
                                                <span class="text-sm text-gray-500">N/A</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
