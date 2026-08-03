@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Attendance Report</h1>
        <a href="{{ route('attendance.index') }}">Back to List</a>
    </div>

    <div>
        <form method="GET">
            <select name="employee_id">
                <option value="">All Employees</option>
                @foreach($employees as $emp)
                    <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                @endforeach
            </select>
            <div>
                <label>Month</label>
                <input type="number" name="month" placeholder="1-12" value="{{ $month }}">
            </div>
            <div>
                <label>Year</label>
                <input type="number" name="year" placeholder="e.g. 2024" value="{{ $year }}">
            </div>
            <div>
                <button type="submit"> Generate
                </button>
            </div>
        </form>
    </div>

    <div>
        <div>
            <p>Present</p>
            <p>{{ $totalPresent }}</p>
        </div>
        <div>
            <p>Absent</p>
            <p>{{ $totalAbsent }}</p>
        </div>
        <div>
            <p>Late</p>
            <p>{{ $totalLate }}</p>
        </div>
        <div>
            <p>Half Day</p>
            <p  ">{{ $totalHalfDay }}</p>
        </div>
    </div>

    <div>
        <div>
            <p>Total Worked Hours</p>
            <p>{{ number_format($totalWorkedHours, 2) }}</p>
        </div>
        <div>
            <p>Total Overtime</p>
            <p>{{ number_format($totalOvertimeHours, 2) }} hrs</p>
        </div>
        <div>
            <p>Total Late Minutes</p>
            <p  ">{{ $totalLateMinutes }}</p>
        </div>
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
                    </tr>
                @empty
                    <tr><td colspan="6">No records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
