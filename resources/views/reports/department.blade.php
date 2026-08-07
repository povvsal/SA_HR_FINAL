@extends('layouts.app')

@section('header', 'Department Report')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Department Report</h1>
        <div class="flex gap-3">
            <a href="{{ route('admin.reports') }}" class="btn-secondary">Back to Reports</a>
            <a href="{{ route('admin.reports.export', 'departments') }}" target="_blank" class="btn-secondary">Export CSV</a>
        </div>
    </div>

    <div class="card">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th class="table-th">Department</th>
                        <th class="table-th">Manager</th>
                        <th class="table-th">Employees</th>
                        <th class="table-th">Budget</th>
                        <th class="table-th">Description</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($departments as $dept)
                        <tr>
                            <td class="table-td font-medium text-gray-800">{{ $dept->name }}</td>
                            <td class="table-td">{{ $dept->manager?->name ?? 'N/A' }}</td>
                            <td class="table-td">{{ $dept->employees_count }}</td>
                            <td class="table-td">${{ number_format($dept->budget, 2) }}</td>
                            <td class="table-td">{{ \Illuminate\Support\Str::limit($dept->description ?? 'N/A', 50) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="table-td text-center text-gray-500">No departments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
