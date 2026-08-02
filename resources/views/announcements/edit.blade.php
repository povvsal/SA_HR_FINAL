@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">Edit Announcement</h1>
        <a href="{{ route('announcements.index') }}" class="text-gray-600 hover:text-gray-900">Back</a>
    </div>

    <form method="POST" action="{{ route('announcements.update', $announcement->id) }}" class="bg-white rounded-lg shadow border border-gray-200 p-6">
        @csrf
        @method('PUT')

        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                <input type="text" name="title" value="{{ old('title', $announcement->title) }}" required
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Content *</label>
                <textarea name="content" rows="5" required
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">{{ old('content', $announcement->content) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Audience *</label>
                <select name="audience" required
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                    <option value="all" {{ old('audience', $announcement->audience) == 'all' ? 'selected' : '' }}>All Users</option>
                    <option value="admin" {{ old('audience', $announcement->audience) == 'admin' ? 'selected' : '' }}>Admin Only</option>
                    <option value="hr" {{ old('audience', $announcement->audience) == 'hr' ? 'selected' : '' }}>HR Only</option>
                    <option value="employee" {{ old('audience', $announcement->audience) == 'employee' ? 'selected' : '' }}>Employee Only</option>
                </select>
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $announcement->is_active) ? 'checked' : '' }}
                    id="is_active" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                <label for="is_active" class="ml-2 block text-sm text-gray-700">Active</label>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Published At</label>
                <input type="date" name="published_at" value="{{ old('published_at', $announcement->published_at?->format('Y-m-d')) }}"
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>
        </div>

        <div class="flex justify-end mt-6">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">Update</button>
        </div>
    </form>
</div>
@endsection
