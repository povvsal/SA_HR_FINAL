@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Department Report</h1>
        <div>
            <a href="{{ route('admin.reports') }}">Back to Reports</a>
            <a href="{{ route('admin.reports.export', 'departments') }}" target="_blank"> Export CSV
            </a>
        </div>
    </div>

    <div>
        <table>
            <thead>
                <tr>
                    <th>Department</th>
                    <th>Manager</th>
                    <th>Employees</th>
                    <th>Budget</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                @forelse($departments as $dept)
                    <tr>
                        <td>{{ $dept->name }}</td>
                        <td>{{ $dept->manager?->name ?? 'N/A' }}</td>
                        <td>{{ $dept->employees_count }}</td>
                        <td>${{ number_format($dept->budget, 2) }}</td>
                        <td>{{ Str::limit($dept->description ?? 'N/A', 50) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">No departments found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
