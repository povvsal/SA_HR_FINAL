@extends('layouts.app')

@section('header', 'Department')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">{{ $department->name }}</h1>
        <div class="flex gap-3">
            <a href="{{ route('departments.edit', $department->id) }}" class="btn-secondary">Edit</a>
            <a href="{{ route('departments.index') }}" class="btn-secondary">Back</a>
        </div>
    </div>

    <div class="card p-6">
        <h3 class="mb-4 text-lg font-semibold text-gray-800">Department Information</h3>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <label class="form-label">Name</label>
                <p class="text-gray-800">{{ $department->name }}</p>
            </div>
            <div>
                <label class="form-label">Manager</label>
                <p class="text-gray-800">{{ $department->manager?->name ?? 'N/A' }}</p>
            </div>
            <div>
                <label class="form-label">Budget</label>
                <p class="text-gray-800">${{ number_format($department->budget, 2) }}</p>
            </div>
            <div class="sm:col-span-2">
                <label class="form-label">Description</label>
                <p class="text-gray-800">{{ $department->description ?? 'N/A' }}</p>
            </div>
        </div>
    </div>

    @if($department->positions && $department->positions->isNotEmpty())
        <div class="card p-6">
            <h3 class="mb-4 text-lg font-semibold text-gray-800">Positions</h3>
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="table-th">Title</th>
                            <th class="table-th">Employees</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($department->positions as $pos)
                            <tr>
                                <td class="table-td">{{ $pos->title }}</td>
                                <td class="table-td">{{ $pos->employees->count() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="card p-6">
        <h3 class="mb-4 text-lg font-semibold text-gray-800">Employees ({{ $employees->count() }})</h3>
        @if($employees->isEmpty())
            <p class="text-sm text-gray-500">No employees in this department.</p>
        @else
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="table-th">Name</th>
                            <th class="table-th">Position</th>
                            <th class="table-th">Email</th>
                            <th class="table-th">Transfer</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($employees as $emp)
                            <tr>
                                <td class="table-td">{{ $emp->name }}</td>
                                <td class="table-td">{{ $emp->position?->title ?? 'N/A' }}</td>
                                <td class="table-td">{{ $emp->email }}</td>
                                <td class="table-td">
                                    <form method="POST" action="{{ route('departments.transfer') }}">
                                        @csrf
                                        <input type="hidden" name="employee_id" value="{{ $emp->id }}">
                                        <select name="department_id" onchange="this.form.submit()" class="form-input text-sm">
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
            </div>
        @endif
    </div>
</div>
@endsection
