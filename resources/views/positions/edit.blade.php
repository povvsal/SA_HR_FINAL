@extends('layouts.app')

@section('header', 'Edit Position')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Edit Position</h1>
        <a href="{{ route('positions.index') }}" class="btn-secondary">Back</a>
    </div>

    <div class="card p-6">
        <form method="POST" action="{{ route('positions.update', $position->id) }}" id="position-form">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="form-label">Title *</label>
                    <input type="text" name="title" value="{{ old('title', $position->title) }}" required class="form-input @error('title') border-danger-500 @enderror">
                    @error('title') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Department</label>
                    <select name="department_id" class="form-input @error('department_id') border-danger-500 @enderror">
                        <option value="">Select Department</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ old('department_id', $position->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                    @error('department_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="3" class="form-input">{{ old('description', $position->description) }}</textarea>
                </div>
            </div>
        </form>
    </div>

    <div class="flex justify-end">
        <button type="submit" form="position-form" class="btn-primary">Update</button>
    </div>
</div>
@endsection
