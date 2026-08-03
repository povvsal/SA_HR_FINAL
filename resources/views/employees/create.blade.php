@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Add New Employee</h1>
        <a href="{{ route('employees.index') }}">Back to Employees</a>
    </div>

    <form method="POST" action="{{ route('employees.store') }}" enctype="multipart/form-data">
        @csrf

        <div>
            <div>
                <label>Profile Photo</label>
                <input type="file" name="photo" accept="image/*">
                @error('photo') <p>{{ $message }}</p> @enderror
            </div>

            <div>
                <div>
                    <label>Full Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required>
                    @error('name') <p>{{ $message }}</p> @enderror
                </div>

                <div>
                    <label>Email *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                    @error('email') <p>{{ $message }}</p> @enderror
                </div>

                <div>
                    <label>Employee ID *</label>
                    <input type="text" name="employee_id" value="{{ old('employee_id') }}" required>
                    @error('employee_id') <p>{{ $message }}</p> @enderror
                </div>

                <div>
                    <label>Password *</label>
                    <input type="password" name="password" required>
                    @error('password') <p>{{ $message }}</p> @enderror
                </div>

                <div>
                    <label>Confirm Password *</label>
                    <input type="password" name="password_confirmation" required>
                </div>

                <div>
                    <label>Role *</label>
                    <select name="role" required>
                        @foreach($roles as $role)
                            <option value="{{ $role->value }}" {{ old('role') == $role->value ? 'selected' : '' }}>{{ $role->label() }}</option>
                        @endforeach
                    </select>
                    @error('role') <p>{{ $message }}</p> @enderror
                </div>

                <div>
                    <label>Phone</label>
                    <input type="text" name="phone" value="{{ old('phone') }}">
                </div>

                <div>
                    <label>Date of Birth</label>
                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}">
                </div>

                <div>
                    <label>Gender</label>
                    <select name="gender">
                        <option value="">Select</option>
                        <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                        <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>

                <div>
                    <label>Department</label>
                    <select name="department_id">
                        <option value="">Select Department</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label>Position</label>
                    <select name="position_id">
                        <option value="">Select Position</option>
                        @foreach($positions as $pos)
                            <option value="{{ $pos->id }}" {{ old('position_id') == $pos->id ? 'selected' : '' }}>{{ $pos->title }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label>Hire Date *</label>
                    <input type="date" name="hire_date" value="{{ old('hire_date') }}" required>
                    @error('hire_date') <p>{{ $message }}</p> @enderror
                </div>

                <div>
                    <label>Employment Status *</label>
                    <select name="employment_status" required>
                        <option value="active" {{ old('employment_status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('employment_status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="terminated" {{ old('employment_status') == 'terminated' ? 'selected' : '' }}>Terminated</option>
                    </select>
                    @error('employment_status') <p>{{ $message }}</p> @enderror
                </div>

                <div>
                    <label>Base Salary</label>
                    <input type="number" name="base_salary" value="{{ old('base_salary', 0) }}" step="0.01">
                </div>

                <div>
                    <label>Address</label>
                    <input type="text" name="address" value="{{ old('address') }}">
                </div>
            </div>
        </div>

        <div>
            <button type="submit"> Save Employee
            </button>
        </div>
    </form>
</div>
@endsection
