@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Edit Employee</h1>
        <a href="{{ route('employees.index') }}">Back to Employees</a>
    </div>

    <form method="POST" action="{{ route('employees.update', $employee->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div>
            <div>
                <label>Profile Photo</label>
                @if($employee->photo)
                    <img src="{{ asset('storage/' . $employee->photo) }}" alt="Current">
                @else
                    <div>
                        <span>{{ substr($employee->name, 0, 1) }}</span>
                    </div>
                @endif
                <input type="file" name="photo" accept="image/*">
            </div>

            <div>
                <div>
                    <label>Full Name *</label>
                    <input type="text" name="name" value="{{ old('name', $employee->name) }}" required>
                    @error('name') <p>{{ $message }}</p> @enderror
                </div>

                <div>
                    <label>Email *</label>
                    <input type="email" name="email" value="{{ old('email', $employee->email) }}" required>
                    @error('email') <p>{{ $message }}</p> @enderror
                </div>

                <div>
                    <label>Employee ID *</label>
                    <input type="text" name="employee_id" value="{{ old('employee_id', $employee->employee_id) }}" required>
                    @error('employee_id') <p>{{ $message }}</p> @enderror
                </div>

                <div>
                    <label>Password (leave empty to keep current)</label>
                    <input type="password" name="password">
                    @error('password') <p>{{ $message }}</p> @enderror
                </div>

                <div>
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation">
                </div>

                <div>
                    <label>Role *</label>
                    <select name="role" required>
                        @foreach($roles as $role)
                            <option value="{{ $role->value }}" {{ old('role', $employee->role) == $role->value ? 'selected' : '' }}>{{ $role->label() }}</option>
                        @endforeach
                    </select>
                    @error('role') <p>{{ $message }}</p> @enderror
                </div>

                <div>
                    <label>Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $employee->phone) }}">
                </div>

                <div>
                    <label>Date of Birth</label>
                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $employee->date_of_birth?->format('Y-m-d')) }}">
                </div>

                <div>
                    <label>Gender</label>
                    <select name="gender">
                        <option value="">Select</option>
                        <option value="male" {{ old('gender', $employee->gender) == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender', $employee->gender) == 'female' ? 'selected' : '' }}>Female</option>
                        <option value="other" {{ old('gender', $employee->gender) == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>

                <div>
                    <label>Department</label>
                    <select name="department_id">
                        <option value="">Select Department</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ old('department_id', $employee->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label>Position</label>
                    <select name="position_id">
                        <option value="">Select Position</option>
                        @foreach($positions as $pos)
                            <option value="{{ $pos->id }}" {{ old('position_id', $employee->position_id) == $pos->id ? 'selected' : '' }}>{{ $pos->title }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label>Hire Date *</label>
                    <input type="date" name="hire_date" value="{{ old('hire_date', $employee->hire_date?->format('Y-m-d')) }}" required>
                    @error('hire_date') <p>{{ $message }}</p> @enderror
                </div>

                <div>
                    <label>Employment Status *</label>
                    <select name="employment_status" required>
                        <option value="active" {{ old('employment_status', $employee->employment_status) == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('employment_status', $employee->employment_status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="terminated" {{ old('employment_status', $employee->employment_status) == 'terminated' ? 'selected' : '' }}>Terminated</option>
                    </select>
                    @error('employment_status') <p>{{ $message }}</p> @enderror
                </div>

                <div>
                    <label>Base Salary</label>
                    <input type="number" name="base_salary" value="{{ old('base_salary', $employee->base_salary) }}" step="0.01">
                </div>

                <div>
                    <label>Address</label>
                    <input type="text" name="address" value="{{ old('address', $employee->address) }}">
                </div>
            </div>
        </div>

        <div>
            <button type="submit"> Update Employee
            </button>
        </div>
    </form>
</div>
@endsection
