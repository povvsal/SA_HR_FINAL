@extends('layouts.app')

@section('header', 'Add Announcement')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Add Announcement</h1>
        <a href="{{ route('announcements.index') }}" class="btn-secondary">Back</a>
    </div>

    <div class="card p-6">
        <form method="POST" action="{{ route('announcements.store') }}" id="announcement-form">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="form-label">Title *</label>
                    <input type="text" name="title" value="{{ old('title') }}" required class="form-input @error('title') border-danger-500 @enderror">
                    @error('title') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Content *</label>
                    <textarea name="content" rows="5" required class="form-input @error('content') border-danger-500 @enderror">{{ old('content') }}</textarea>
                    @error('content') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Audience *</label>
                    <select name="audience" required class="form-input @error('audience') border-danger-500 @enderror">
                        <option value="all" {{ old('audience') == 'all' ? 'selected' : '' }}>All Users</option>
                        <option value="admin" {{ old('audience') == 'admin' ? 'selected' : '' }}>Admin Only</option>
                        <option value="hr" {{ old('audience') == 'hr' ? 'selected' : '' }}>HR Only</option>
                        <option value="employee" {{ old('audience') == 'employee' ? 'selected' : '' }}>Employee Only</option>
                    </select>
                    @error('audience') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} id="is_active" class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                    <label for="is_active" class="text-sm text-gray-700">Active</label>
                </div>

                <div>
                    <label class="form-label">Published At</label>
                    <input type="date" name="published_at" value="{{ old('published_at') }}" class="form-input">
                </div>
            </div>
        </form>
    </div>

    <div class="flex justify-end">
        <button type="submit" form="announcement-form" class="btn-primary">Save</button>
    </div>
</div>
@endsection
