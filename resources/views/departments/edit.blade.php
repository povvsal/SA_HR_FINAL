@extends('layouts.app')

@section('header', 'Edit Department')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Edit Department</h1>
        <a href="{{ route('departments.index') }}" class="btn-secondary">Back</a>
    </div>

    <div class="card p-6">
        <form method="POST" action="{{ route('departments.update', $department->id) }}" id="department-form">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" value="{{ old('name', $department->name) }}" required class="form-input @error('name') border-danger-500 @enderror">
                    @error('name') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Manager</label>
                    <select name="manager_id" class="form-input @error('manager_id') border-danger-500 @enderror">
                        <option value="">Select Manager</option>
                        @foreach($managers as $manager)
                            <option value="{{ $manager->id }}" {{ old('manager_id', $department->manager_id) == $manager->id ? 'selected' : '' }}>{{ $manager->name }} ({{ $manager->role }})</option>
                        @endforeach
                    </select>
                    @error('manager_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Budget</label>
                    <input type="number" name="budget" value="{{ old('budget', $department->budget) }}" step="0.01" class="form-input">
                </div>

                <div>
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="3" class="form-input">{{ old('description', $department->description) }}</textarea>
                </div>
            </div>
        </form>
    </div>

    <div class="flex justify-end">
        <button type="submit" form="department-form" class="btn-primary">Update</button>
    </div>
</div>
@endsection
