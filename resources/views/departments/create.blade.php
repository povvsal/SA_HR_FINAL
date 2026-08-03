@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Add Department</h1>
        <a href="{{ route('departments.index') }}">Back</a>
    </div>

    <form method="POST" action="{{ route('departments.store') }}">
        @csrf

        <div>
            <div>
                <label>Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
                @error('name') <p>{{ $message }}</p> @enderror
            </div>

            <div>
                <label>Manager</label>
                <select name="manager_id">
                    <option value="">Select Manager</option>
                    @foreach($managers as $manager)
                        <option value="{{ $manager->id }}" {{ old('manager_id') == $manager->id ? 'selected' : '' }}>{{ $manager->name }} ({{ $manager->role }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Budget</label>
                <input type="number" name="budget" value="{{ old('budget', 0) }}" step="0.01">
            </div>

            <div>
                <label>Description</label>
                <textarea name="description" rows="3">{{ old('description') }}</textarea>
            </div>
        </div>

        <div>
            <button type="submit">Save</button>
        </div>
    </form>
</div>
@endsection
