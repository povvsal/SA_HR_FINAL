@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Attendance</h1>
        <a href="{{ route('attendance.report') }}"> Reports
        </a>
    </div>

    <div>
        <form method="GET">
            <select name="employee_id">
                <option value="">All Employees</option>
                @foreach($employees as $emp)
                    <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                @endforeach
            </select>
            <input type="date" name="date" value="{{ request('date') }}">
            <input type="number" name="month" placeholder="Month (1-12)" value="{{ request('month') }}">
            <button type="submit"> Filter
            </button>
        </form>
    </div>

    <div>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Employee</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Worked</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $att)
                    <tr>
                        <td>{{ $att->date->format('Y-m-d') }}</td>
                        <td>{{ $att->employee?->name ?? 'N/A' }}</td>
                        <td>{{ $att->check_in?->format('H:i') ?? 'N/A' }}</td>
                        <td>{{ $att->check_out?->format('H:i') ?? 'N/A' }}</td>
                        <td>{{ $att->worked_hours }} hrs</td>
                        <td>
                            <span>
                                {{ ucfirst($att->status) }}
                            </span>
                        </td>
                        <td>
                            <a>View</a>
                            <a href="{{ route('attendance.edit', $att->id) }}">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">No attendance records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $attendances->links() }}
</div>
@endsection
