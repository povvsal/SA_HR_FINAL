@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">{{ $position->title }}</h1>
        <div class="flex space-x-2">
            <a href="{{ route('positions.edit', $position->id) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Edit</a>
            <a href="{{ route('positions.index') }}" class="text-gray-600 hover:text-gray-900">Back</a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Position Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-medium text-gray-500">Title</label>
                <p class="text-gray-900">{{ $position->title }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Department</label>
                <p class="text-gray-900">{{ $position->department?->name ?? 'N/A' }}</p>
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-medium text-gray-500">Description</label>
                <p class="text-gray-900">{{ $position->description ?? 'N/A' }}</p>
            </div>
        </div>
    </div>

    @if($position->employees && $position->employees->isNotEmpty())
        <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Employees ({{ $position->employees->count() }})</h3>
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Name</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Email</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($position->employees as $emp)
                        <tr>
                            <td class="px-4 py-2">{{ $emp->name }}</td>
                            <td class="px-4 py-2">{{ $emp->email }}</td>
                            <td class="px-4 py-2">{{ ucfirst($emp->employment_status) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
