@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">Employee Profile</h1>
        <div class="flex space-x-2">
            <a href="{{ route('employees.edit', $employee->id) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">
                Edit
            </a>
            <a href="{{ route('employees.index') }}" class="text-gray-600 hover:text-gray-900">
                Back to List
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow border border-gray-200 p-6 text-center">
            @if($employee->photo)
                <img src="{{ asset('storage/' . $employee->photo) }}" alt="Profile" class="w-32 h-32 rounded-full mx-auto object-cover">
            @else
                <div class="w-32 h-32 bg-gray-300 rounded-full mx-auto flex items-center justify-center">
                    <span class="text-4xl font-medium text-gray-600">{{ substr($employee->name, 0, 1) }}</span>
                </div>
            @endif
            <h2 class="text-xl font-semibold mt-4">{{ $employee->name }}</h2>
            <p class="text-gray-600">{{ $employee->position?->title ?? 'N/A' }}</p>
            <p class="text-sm text-gray-500">{{ $employee->department?->name ?? 'N/A' }}</p>

            <form method="POST" action="{{ route('employees.reset-password', $employee->id) }}" class="mt-4">
                @csrf
                <div class="flex items-center space-x-2">
                    <input type="password" name="password" required placeholder="New password"
                        class="flex-1 px-3 py-2 border border-gray-300 rounded-md text-sm">
                    <input type="password" name="password_confirmation" required placeholder="Confirm"
                        class="flex-1 px-3 py-2 border border-gray-300 rounded-md text-sm">
                </div>
                <button type="submit" class="mt-2 bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 text-sm">
                    Reset Password
                </button>
            </form>
        </div>

        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Personal Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium text-gray-500">Full Name</label>
                        <p class="text-gray-900">{{ $employee->name }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Email</label>
                        <p class="text-gray-900">{{ $employee->email }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Employee ID</label>
                        <p class="text-gray-900">{{ $employee->employee_id }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Role</label>
                        <p class="text-gray-900">{{ ucfirst($employee->role) }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Phone</label>
                        <p class="text-gray-900">{{ $employee->phone ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Date of Birth</label>
                        <p class="text-gray-900">{{ $employee->date_of_birth?->format('Y-m-d') ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Gender</label>
                        <p class="text-gray-900">{{ ucfirst($employee->gender ?? 'N/A') }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Hire Date</label>
                        <p class="text-gray-900">{{ $employee->hire_date?->format('Y-m-d') ?? 'N/A' }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium text-gray-500">Address</label>
                        <p class="text-gray-900">{{ $employee->address ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Employment Status</label>
                        <p class="text-gray-900">{{ ucfirst($employee->employment_status) }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Base Salary</label>
                        <p class="text-gray-900">${{ number_format($employee->base_salary, 2) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Leave Balance ({{ now()->year }})</h3>
                @if($currentLeaveBalance->isEmpty())
                    <p class="text-sm text-gray-500">No leave balance records.</p>
                @else
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Leave Type</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">Total</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">Used</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">Remaining</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($currentLeaveBalance as $balance)
                                <tr>
                                    <td class="px-4 py-2">{{ $balance->leaveType->name }}</td>
                                    <td class="px-4 py-2 text-right">{{ $balance->total_days }}</td>
                                    <td class="px-4 py-2 text-right">{{ $balance->used_days }}</td>
                                    <td class="px-4 py-2 text-right">{{ $balance->remaining_days }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Attendance</h3>
                @if($recentAttendance->isEmpty())
                    <p class="text-sm text-gray-500">No attendance records.</p>
                @else
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Date</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Check In</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Check Out</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Worked</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentAttendance as $att)
                                <tr>
                                    <td class="px-4 py-2">{{ $att->date->format('Y-m-d') }}</td>
                                    <td class="px-4 py-2">{{ $att->check_in?->format('H:i') ?? 'N/A' }}</td>
                                    <td class="px-4 py-2">{{ $att->check_out?->format('H:i') ?? 'N/A' }}</td>
                                    <td class="px-4 py-2">{{ $att->worked_hours }} hrs</td>
                                    <td class="px-4 py-2">
                                        <span class="px-2 py-1 text-xs font-medium rounded-full {{ $att->getStatusBadgeClass() }}">
                                            {{ ucfirst($att->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Payroll History</h3>
                @if($employee->payrolls->isEmpty())
                    <p class="text-sm text-gray-500">No payroll records.</p>
                @else
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Period</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">Net Salary</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Status</th>
                                <th class="px-4 py-2 text-center text-xs font-medium text-gray-500">Payslip</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($employee->payrolls as $payroll)
                                <tr>
                                    <td class="px-4 py-2">{{ $payroll->month }}/{{ $payroll->year }}</td>
                                    <td class="px-4 py-2 text-right">${{ number_format($payroll->net_salary, 2) }}</td>
                                    <td class="px-4 py-2">
                                        <span class="px-2 py-1 text-xs font-medium rounded-full {{ $payroll->getStatusBadgeClass() }}">
                                            {{ ucfirst($payroll->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2 text-center">
                                        @if($payroll->payslip)
                                            <a href="{{ route('payroll.pdf', $payroll->id) }}" target="_blank" class="text-blue-600 hover:text-blue-900">View PDF</a>
                                        @else
                                            <span class="text-gray-400">N/A</span>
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
