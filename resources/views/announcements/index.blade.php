@extends('layouts.app')

@section('header', 'Announcements')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Announcements</h1>
        <a href="{{ route('announcements.create') }}" class="btn-primary">New Announcement</a>
    </div>

    <div class="card p-6">
        <form method="GET" class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <select name="is_active" class="form-input">
                    <option value="">All</option>
                    <option value="1" {{ request('is_active') == '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ request('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search announcements..." class="form-input">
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
                    <th class="table-th">Audience</th>
                    <th class="table-th">Published</th>
                    <th class="table-th">Status</th>
                    <th class="table-th text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($announcements as $announcement)
                    <tr>
                        <td class="table-td font-medium text-gray-800">{{ $announcement->title }}</td>
                        <td class="table-td">{{ ucfirst($announcement->audience) }}</td>
                        <td class="table-td">{{ $announcement->published_at?->format('Y-m-d') ?? 'N/A' }}</td>
                        <td class="table-td">
                            <span class="status-badge
                                @if($announcement->is_active) bg-success-100 text-success-800
                                @else bg-danger-100 text-danger-800 @endif">
                                {{ $announcement->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="table-td text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('announcements.show', $announcement->id) }}" class="text-sm text-primary-600 hover:underline">View</a>
                                <a href="{{ route('announcements.edit', $announcement->id) }}" class="text-sm text-gray-600 hover:text-primary-600">Edit</a>
                                <form method="POST" action="{{ route('announcements.destroy', $announcement->id) }}"
                                    onsubmit="return confirm('Are you sure?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-sm text-danger-600 hover:text-danger-700">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="table-td text-center text-gray-500">No announcements found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $announcements->links() }}
    </div>
</div>
@endsection
