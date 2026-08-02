@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">Departments</h1>
        <a href="{{ route('departments.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
            Add Department
        </a>
    </div>

    <div class="bg-white rounded-lg shadow border border-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Manager</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Employees</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Budget</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($departments as $dept)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ $dept->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $dept->manager?->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-gray-900">{{ $dept->employees_count }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right">${{ number_format($dept->budget, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right space-x-2">
                            <a href="{{ route('departments.show', $dept->id) }}" class="text-blue-600 hover:text-blue-900">View</a>
                            <a href="{{ route('departments.edit', $dept->id) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                            <form method="POST" action="{{ route('departments.destroy', $dept->id) }}" class="inline-block"
                                onsubmit="return confirm('Are you sure?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">No departments found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $departments->links() }}
</div>
@endsection
