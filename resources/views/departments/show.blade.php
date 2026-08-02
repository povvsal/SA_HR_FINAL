@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">{{ $department->name }}</h1>
        <div class="flex space-x-2">
            <a href="{{ route('departments.edit', $department->id) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Edit</a>
            <a href="{{ route('departments.index') }}" class="text-gray-600 hover:text-gray-900">Back</a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Department Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-medium text-gray-500">Name</label>
                <p class="text-gray-900">{{ $department->name }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Manager</label>
                <p class="text-gray-900">{{ $department->manager?->name ?? 'N/A' }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Budget</label>
                <p class="text-gray-900">${{ number_format($department->budget, 2) }}</p>
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-medium text-gray-500">Description</label>
                <p class="text-gray-900">{{ $department->description ?? 'N/A' }}</p>
            </div>
        </div>
    </div>

    @if($department->positions && $department->positions->isNotEmpty())
        <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Positions</h3>
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Title</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Employees</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($department->positions as $pos)
                        <tr>
                            <td class="px-4 py-2">{{ $pos->title }}</td>
                            <td class="px-4 py-2">{{ $pos->employees->count() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Employees ({{ $employees->count() }})</h3>
        @if($employees->isEmpty())
            <p class="text-sm text-gray-500">No employees in this department.</p>
        @else
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Name</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Position</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Email</th>
                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($employees as $emp)
                        <tr>
                            <td class="px-4 py-2">{{ $emp->name }}</td>
                            <td class="px-4 py-2">{{ $emp->position?->title ?? 'N/A' }}</td>
                            <td class="px-4 py-2">{{ $emp->email }}</td>
                            <td class="px-4 py-2 text-right">
                                <form method="POST" action="{{ route('departments.transfer') }}" class="inline-block">
                                    @csrf
                                    <input type="hidden" name="employee_id" value="{{ $emp->id }}">
                                    <select name="department_id" onchange="this.form.submit()" class="text-sm border border-gray-300 rounded">
                                        <option value="{{ $department->id }}" selected>Current: {{ $department->name }}</option>
                                        @foreach(\App\Models\Department::all() as $d)
                                            @if($d->id !== $department->id)
                                                <option value="{{ $d->id }}">{{ $d->name }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
