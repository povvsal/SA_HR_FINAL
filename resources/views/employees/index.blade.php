@extends('layouts.app')

@section('header', 'Employees')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Employees</h1>
        <a href="{{ route('employees.create') }}" class="btn-primary">Add Employee</a>
    </div>

    <div class="card p-6">
        <form method="GET" class="grid grid-cols-1 gap-4 sm:grid-cols-4">
            <div class="sm:col-span-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search employees..."
                    class="form-input">
            </div>
            <div>
                <select name="department" class="form-input">
                    <option value="">All Departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ request('department') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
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
            <div class="sm:col-span-4">
                <button type="submit" class="btn-secondary">Apply Filters</button>
            </div>
        </form>
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th class="table-th">Employee</th>
                    <th class="table-th">Department</th>
                    <th class="table-th">Position</th>
                    <th class="table-th">Status</th>
                    <th class="table-th text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $employee)
                    <tr>
                        <td class="table-td">
                            <div class="flex items-center gap-3">
                                <div class="avatar-sm">
                                    @if($employee->photo)
                                        <img src="{{ asset('storage/' . $employee->photo) }}" alt="{{ $employee->name }}" class="h-full w-full rounded-full object-cover">
                                    @else
                                        <div class="flex h-full w-full items-center justify-center rounded-full bg-primary-600 text-white">{{ substr($employee->name, 0, 1) }}</div>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800">{{ $employee->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $employee->email }}</p>
                                    <p class="text-xs text-gray-400">{{ $employee->employee_id }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="table-td">{{ $employee->department?->name ?? 'N/A' }}</td>
                        <td class="table-td">{{ $employee->position?->title ?? 'N/A' }}</td>
                        <td class="table-td">
                            <span class="status-badge
                                @if($employee->employment_status == 'active') bg-success-100 text-success-800
                                @elseif($employee->employment_status == 'inactive') bg-warning-100 text-warning-800
                                @else bg-danger-100 text-danger-800 @endif">
                                {{ ucfirst($employee->employment_status) }}
                            </span>
                        </td>
                        <td class="table-td text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('employees.show', $employee->id) }}" class="text-sm text-primary-600 hover:underline">View</a>
                                <a href="{{ route('employees.edit', $employee->id) }}" class="text-sm text-gray-600 hover:text-primary-600">Edit</a>
                                <form method="POST" action="{{ route('employees.destroy', $employee->id) }}"
                                    onsubmit="return confirm('Are you sure you want to delete this employee?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-sm text-danger-600 hover:text-danger-700">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="table-td text-center text-gray-500">No employees found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $employees->links() }}
    </div>
</div>
@endsection
