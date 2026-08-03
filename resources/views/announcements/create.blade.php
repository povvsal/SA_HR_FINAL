@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Add Announcement</h1>
        <a href="{{ route('announcements.index') }}">Back</a>
    </div>

    <form method="POST" action="{{ route('announcements.store') }}">
        @csrf

        <div>
            <div>
                <label>Title *</label>
                <input type="text" name="title" value="{{ old('title') }}" required>
            </div>

            <div>
                <label>Content *</label>
                <textarea name="content" rows="5" required>{{ old('content') }}</textarea>
            </div>

            <div>
                <label>Audience *</label>
                <select name="audience" required>
                    <option value="all" {{ old('audience') == 'all' ? 'selected' : '' }}>All Users</option>
                    <option value="admin" {{ old('audience') == 'admin' ? 'selected' : '' }}>Admin Only</option>
                    <option value="hr" {{ old('audience') == 'hr' ? 'selected' : '' }}>HR Only</option>
                    <option value="employee" {{ old('audience') == 'employee' ? 'selected' : '' }}>Employee Only</option>
                </select>
            </div>

            <div>
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                    id="is_active">
                <label for="is_active">Active</label>
            </div>

            <div>
                <label>Published At</label>
                <input type="date" name="published_at" value="{{ old('published_at') }}">
            </div>
        </div>

        <div>
            <button type="submit">Save</button>
        </div>
    </form>
</div>
@endsection
