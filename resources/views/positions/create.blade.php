@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Add Position</h1>
        <a href="{{ route('positions.index') }}">Back</a>
    </div>

    <form method="POST" action="{{ route('positions.store') }}">
        @csrf

        <div>
            <div>
                <label>Title *</label>
                <input type="text" name="title" value="{{ old('title') }}" required>
            </div>

            <div>
                <label>Department</label>
                <select name="department_id">
                    <option value="">Select Department</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ old('department_id', $position->department_id ?? null) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                    @endforeach
                </select>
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
