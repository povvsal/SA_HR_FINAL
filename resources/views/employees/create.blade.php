@extends('layouts.app')

@section('header', 'Add New Employee')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Add New Employee</h1>
        <a href="{{ route('employees.index') }}" class="btn-secondary">Back to Employees</a>
    </div>

    <div class="card p-6">
        <form method="POST" action="{{ route('employees.store') }}" enctype="multipart/form-data" id="employee-form" class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            @csrf
            <div class="lg:col-span-1">
                <label class="form-label">Profile Photo</label>
                <input type="file" name="photo" accept="image/*" class="file-input">
                @error('photo') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="lg:col-span-2 grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="form-input @error('name') border-danger-500 @enderror">
                    @error('name') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="form-input @error('email') border-danger-500 @enderror">
                    @error('email') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Employee ID *</label>
                    <input type="text" name="employee_id" value="{{ old('employee_id') }}" required class="form-input @error('employee_id') border-danger-500 @enderror">
                    @error('employee_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Password *</label>
                    <input type="password" name="password" required class="form-input @error('password') border-danger-500 @enderror">
                    @error('password') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Confirm Password *</label>
                    <input type="password" name="password_confirmation" required class="form-input">
                </div>

                <div>
                    <label class="form-label">Role *</label>
                    <select name="role" required class="form-input @error('role') border-danger-500 @enderror">
                        @foreach($roles as $role)
                            <option value="{{ $role->value }}" {{ old('role') == $role->value ? 'selected' : '' }}>{{ $role->label() }}</option>
                        @endforeach
                    </select>
                    @error('role') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="form-input">
                </div>

                <div>
                    <label class="form-label">Date of Birth</label>
                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" class="form-input">
                </div>

                <div>
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-input">
                        <option value="">Select</option>
                        <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                        <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>

                <div>
                    <label class="form-label">Department</label>
                    <select name="department_id" class="form-input">
                        <option value="">Select Department</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label">Position</label>
                    <select name="position_id" class="form-input">
                        <option value="">Select Position</option>
                        @foreach($positions as $pos)
                            <option value="{{ $pos->id }}" {{ old('position_id') == $pos->id ? 'selected' : '' }}>{{ $pos->title }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label">Hire Date *</label>
                    <input type="date" name="hire_date" value="{{ old('hire_date') }}" required class="form-input @error('hire_date') border-danger-500 @enderror">
                    @error('hire_date') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Employment Status *</label>
                    <select name="employment_status" required class="form-input @error('employment_status') border-danger-500 @enderror">
                        <option value="active" {{ old('employment_status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('employment_status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="terminated" {{ old('employment_status') == 'terminated' ? 'selected' : '' }}>Terminated</option>
                    </select>
                    @error('employment_status') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Base Salary</label>
                    <input type="number" name="base_salary" value="{{ old('base_salary', 0) }}" step="0.01" class="form-input">
                </div>

                <div class="sm:col-span-2">
                    <label class="form-label">Address</label>
                    <input type="text" name="address" value="{{ old('address') }}" class="form-input">
                </div>
            </div>
        </form>
    </div>

    <div class="flex justify-end">
        <button type="submit" form="employee-form" class="btn-primary">Save Employee</button>
    </div>
</div>
@endsection
