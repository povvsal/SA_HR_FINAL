@extends('layouts.app')

@section('header', 'Employee Report')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Employee Report</h1>
        <div class="flex gap-3">
            <a href="{{ route('admin.reports') }}" class="btn-secondary">Back to Reports</a>
            <a href="{{ route('admin.reports.export', 'employees') }}" target="_blank" class="btn-secondary">Export CSV</a>
        </div>
    </div>

    <div class="card p-6">
        <form method="GET" class="grid grid-cols-1 gap-4 sm:grid-cols-5">
            <div class="sm:col-span-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, email, employee ID..." class="form-input">
            </div>
            <div>
                <select name="department_id" class="form-input">
                    <option value="">All Departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="status" class="form-input">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="terminated" {{ request('status') == 'terminated' ? 'selected' : '' }}>Terminated</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="btn-secondary w-full">Apply Filters</button>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th class="table-th">Name</th>
                        <th class="table-th">Employee ID</th>
                        <th class="table-th">Email</th>
                        <th class="table-th">Department</th>
                        <th class="table-th">Position</th>
                        <th class="table-th">Hire Date</th>
                        <th class="table-th">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $emp)
                        <tr>
                            <td class="table-td">{{ $emp->name }}</td>
                            <td class="table-td">{{ $emp->employee_id ?? 'N/A' }}</td>
                            <td class="table-td">{{ $emp->email }}</td>
                            <td class="table-td">{{ $emp->department?->name ?? 'N/A' }}</td>
                            <td class="table-td">{{ $emp->position?->title ?? 'N/A' }}</td>
                            <td class="table-td">{{ $emp->hire_date?->format('Y-m-d') ?? 'N/A' }}</td>
                            <td class="table-td">
                                <span class="status-badge
                                    @if($emp->employment_status == 'active') bg-success-100 text-success-800
                                    @elseif($emp->employment_status == 'inactive') bg-warning-100 text-warning-800
                                    @else bg-danger-100 text-danger-800 @endif">
                                    {{ ucfirst($emp->employment_status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="table-td text-center text-gray-500">No employees found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
