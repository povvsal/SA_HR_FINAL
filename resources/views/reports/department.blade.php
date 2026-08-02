@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">Department Report</h1>
        <div class="flex space-x-2">
            <a href="{{ route('admin.reports') }}" class="text-gray-600 hover:text-gray-900">Back to Reports</a>
            <a href="{{ route('admin.reports.export', 'departments') }}" target="_blank"
                class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                Export CSV
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow border border-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Department</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Manager</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Employees</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Budget</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($departments as $dept)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ $dept->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $dept->manager?->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-gray-900">{{ $dept->employees_count }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-gray-900">${{ number_format($dept->budget, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ Str::limit($dept->description ?? 'N/A', 50) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">No departments found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
