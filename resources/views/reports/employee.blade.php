@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Employee Report</h1>
        <div>
            <a href="{{ route('admin.reports') }}">Back to Reports</a>
            <a href="{{ route('admin.reports.export', 'employees') }}" target="_blank"> Export CSV
            </a>
        </div>
    </div>

    <div>
        <form method="GET">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, email, employee ID...">
            <select name="department_id">
                <option value="">All Departments</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                @endforeach
            </select>
            <select name="status">
                <option value="">All Statuses</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                <option value="terminated" {{ request('status') == 'terminated' ? 'selected' : '' }}>Terminated</option>
            </select>
            <button type="submit">Filter</button>
        </form>
    </div>

    <div>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Employee ID</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th>Position</th>
                    <th>Hire Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $emp)
                    <tr>
                        <td>{{ $emp->name }}</td>
                        <td>{{ $emp->employee_id ?? 'N/A' }}</td>
                        <td>{{ $emp->email }}</td>
                        <td>{{ $emp->department?->name ?? 'N/A' }}</td>
                        <td>{{ $emp->position?->title ?? 'N/A' }}</td>
                        <td>{{ $emp->hire_date?->format('Y-m-d') ?? 'N/A' }}</td>
                        <td>
                            <span>
                                {{ ucfirst($emp->employment_status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">No employees found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
