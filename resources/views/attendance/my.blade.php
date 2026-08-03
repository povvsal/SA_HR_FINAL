@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>My Attendance</h1>
    </div>

    <form method="GET">
        <div>
            <label>Month</label>
            <input type="number" name="month" placeholder="1-12" value="{{ $month }}">
        </div>
        <div>
            <label>Year</label>
            <input type="number" name="year" placeholder="e.g. 2024" value="{{ $year }}">
        </div>
        <div>
            <button type="submit"> Filter
            </button>
        </div>
    </form>

    <div>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Worked</th>
                    <th>Overtime</th>
                    <th>Status</th>
                    <th>Late</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $att)
                    <tr>
                        <td>{{ $att->date->format('Y-m-d') }}</td>
                        <td>{{ $att->check_in?->format('H:i') ?? 'N/A' }}</td>
                        <td>{{ $att->check_out?->format('H:i') ?? 'N/A' }}</td>
                        <td>{{ $att->worked_hours }} hrs</td>
                        <td>{{ $att->overtime_hours }} hrs</td>
                        <td>
                            <span>
                                {{ ucfirst($att->status) }}
                            </span>
                        </td>
                        <td>{{ $att->late_minutes }} min</td>
                    </tr>
                @empty
                    <tr><td colspan="7">No attendance records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
