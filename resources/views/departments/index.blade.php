@extends('layouts.app')

@section('header', 'Departments')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Departments</h1>
        <a href="{{ route('departments.create') }}" class="btn-primary">Add Department</a>
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th class="table-th">Name</th>
                    <th class="table-th">Manager</th>
                    <th class="table-th">Employees</th>
                    <th class="table-th">Budget</th>
                    <th class="table-th text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($departments as $dept)
                    <tr>
                        <td class="table-td font-medium text-gray-800">{{ $dept->name }}</td>
                        <td class="table-td">{{ $dept->manager?->name ?? 'N/A' }}</td>
                        <td class="table-td">{{ $dept->employees_count }}</td>
                        <td class="table-td">${{ number_format($dept->budget, 2) }}</td>
                        <td class="table-td text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('departments.show', $dept->id) }}" class="text-sm text-primary-600 hover:underline">View</a>
                                <a href="{{ route('departments.edit', $dept->id) }}" class="text-sm text-gray-600 hover:text-primary-600">Edit</a>
                                <form method="POST" action="{{ route('departments.destroy', $dept->id) }}"
                                    onsubmit="return confirm('Are you sure?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-sm text-danger-600 hover:text-danger-700">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="table-td text-center text-gray-500">No departments found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $departments->links() }}
    </div>
</div>
@endsection
