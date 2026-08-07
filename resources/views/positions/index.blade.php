@extends('layouts.app')

@section('header', 'Positions')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Positions</h1>
        <a href="{{ route('positions.create') }}" class="btn-primary">Add Position</a>
    </div>

    <div class="card p-6">
        <form method="GET" class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="sm:col-span-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search positions..." class="form-input">
            </div>
            <div>
                <select name="department_id" class="form-input">
                    <option value="">All Departments</option>
                    @foreach(\App\Models\Department::all() as $dept)
                        <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-3">
                <button type="submit" class="btn-secondary">Apply Filters</button>
            </div>
        </form>
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th class="table-th">Title</th>
                    <th class="table-th">Department</th>
                    <th class="table-th">Employees</th>
                    <th class="table-th text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($positions as $pos)
                    <tr>
                        <td class="table-td font-medium text-gray-800">{{ $pos->title }}</td>
                        <td class="table-td">{{ $pos->department?->name ?? 'N/A' }}</td>
                        <td class="table-td">{{ $pos->employees->count() }}</td>
                        <td class="table-td text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('positions.show', $pos->id) }}" class="text-sm text-primary-600 hover:underline">View</a>
                                <a href="{{ route('positions.edit', $pos->id) }}" class="text-sm text-gray-600 hover:text-primary-600">Edit</a>
                                <form method="POST" action="{{ route('positions.destroy', $pos->id) }}"
                                    onsubmit="return confirm('Are you sure?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-sm text-danger-600 hover:text-danger-700">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="table-td text-center text-gray-500">No positions found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $positions->links() }}
    </div>
</div>
@endsection
