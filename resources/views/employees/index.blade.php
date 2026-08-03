@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Employees</h1>
        <a href="{{ route('employees.create') }}"> Add Employee
        </a>
    </div>

    <div>
        <form method="GET">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search...">
            <select name="department">
                <option value="">All Departments</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ request('department') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                @endforeach
            </select>
            <select name="status">
                <option value="">All Statuses</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                <option value="terminated" {{ request('status') == 'terminated' ? 'selected' : '' }}>Terminated</option>
            </select>
            <button type="submit"> Filter
            </button>
        </form>
    </div>

    <div>
        <table>
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Department</th>
                    <th>Position</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $employee)
                    <tr>
                        <td>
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
                                    <p>{{ $employee->email }}</p>
                                    <p>{{ $employee->employee_id }}</p>
                                </div>
                            </div>
                        </td>
                        <td>{{ $employee->department?->name ?? 'N/A' }}</td>
                        <td>{{ $employee->position?->title ?? 'N/A' }}</td>
                        <td>
                            <span>
                                {{ ucfirst($employee->employment_status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('employees.show', $employee->id) }}">View</a>
                            <a href="{{ route('employees.edit', $employee->id) }}">Edit</a>
                            <form method="POST" action="{{ route('employees.destroy', $employee->id) }}"
                                onsubmit="return confirm('Are you sure you want to delete this employee?')">
                                @csrf @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No employees found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $employees->links() }}
    </div>
</div>
@endsection
