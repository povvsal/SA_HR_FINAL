@extends('layouts.app')

@section('header', 'Position')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">{{ $position->title }}</h1>
        <div class="flex gap-3">
            <a href="{{ route('positions.edit', $position->id) }}" class="btn-secondary">Edit</a>
            <a href="{{ route('positions.index') }}" class="btn-secondary">Back</a>
        </div>
    </div>

    <div class="card p-6">
        <h3 class="mb-4 text-lg font-semibold text-gray-800">Position Information</h3>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <label class="form-label">Title</label>
                <p class="text-gray-800">{{ $position->title }}</p>
            </div>
            <div>
                <label class="form-label">Department</label>
                <p class="text-gray-800">{{ $position->department?->name ?? 'N/A' }}</p>
            </div>
            <div class="sm:col-span-2">
                <label class="form-label">Description</label>
                <p class="text-gray-800">{{ $position->description ?? 'N/A' }}</p>
            </div>
        </div>
    </div>

    @if($position->employees && $position->employees->isNotEmpty())
        <div class="card p-6">
            <h3 class="mb-4 text-lg font-semibold text-gray-800">Employees ({{ $position->employees->count() }})</h3>
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="table-th">Name</th>
                            <th class="table-th">Email</th>
                            <th class="table-th">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($position->employees as $emp)
                            <tr>
                                <td class="table-td">{{ $emp->name }}</td>
                                <td class="table-td">{{ $emp->email }}</td>
                                <td class="table-td">
                                    <span class="status-badge
                                        @if($emp->employment_status == 'active') bg-success-100 text-success-800
                                        @elseif($emp->employment_status == 'inactive') bg-warning-100 text-warning-800
                                        @else bg-danger-100 text-danger-800 @endif">
                                        {{ ucfirst($emp->employment_status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
