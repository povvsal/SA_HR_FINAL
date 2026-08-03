@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Edit Position</h1>
        <a href="{{ route('positions.index') }}">Back</a>
    </div>

    <form method="POST" action="{{ route('positions.update', $position->id) }}">
        @csrf
        @method('PUT')

        <div>
            <div>
                <label>Title *</label>
                <input type="text" name="title" value="{{ old('title', $position->title) }}" required>
            </div>

            <div>
                <label>Department</label>
                <select name="department_id">
                    <option value="">Select Department</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ old('department_id', $position->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Description</label>
                <textarea name="description" rows="3">{{ old('description', $position->description) }}</textarea>
            </div>
        </div>

        <div>
            <button type="submit">Update</button>
        </div>
    </form>
</div>
@endsection
