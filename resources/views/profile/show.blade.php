@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>My Profile</h1>
    </div>

    <div>
        <div>
            @if($user->photo)
                <img src="{{ asset('storage/' . $user->photo) }}" alt="Profile">
            @else
                <div>
                    <span>{{ substr($user->name, 0, 1) }}</span>
                </div>
            @endif
            <h2>{{ $user->name }}</h2>
            <p>{{ $user->position?->title ?? 'N/A' }}</p>
            <p>{{ $user->department?->name ?? 'N/A' }}</p>
            <a href="{{ route('profile.edit') }}"> Edit Profile
            </a>
        </div>

        <div>
            <h3>Personal Information</h3>
            <div>
                <div>
                    <label>Full Name</label>
                    <p>{{ $user->name }}</p>
                </div>
                <div>
                    <label>Email</label>
                    <p>{{ $user->email }}</p>
                </div>
                <div>
                    <label>Employee ID</label>
                    <p>{{ $user->employee_id ?? 'N/A' }}</p>
                </div>
                <div>
                    <label>Role</label>
                    <p>{{ ucfirst($user->role) }}</p>
                </div>
                <div>
                    <label>Phone</label>
                    <p>{{ $user->phone ?? 'N/A' }}</p>
                </div>
                <div>
                    <label>Date of Birth</label>
                    <p>{{ $user->date_of_birth?->format('Y-m-d') ?? 'N/A' }}</p>
                </div>
                <div>
                    <label>Gender</label>
                    <p>{{ ucfirst($user->gender ?? 'N/A') }}</p>
                </div>
                <div>
                    <label>Hire Date</label>
                    <p>{{ $user->hire_date?->format('Y-m-d') ?? 'N/A' }}</p>
                </div>
                <div>
                    <label>Address</label>
                    <p>{{ $user->address ?? 'N/A' }}</p>
                </div>
                <div>
                    <label>Employment Status</label>
                    <p>{{ ucfirst($user->employment_status) }}</p>
                </div>
                <div>
                    <label>Base Salary</label>
                    <p>${{ number_format($user->base_salary, 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    <div>
        <div>
            <h3>Change Password</h3>
            <form method="POST" action="{{ route('profile.password') }}">
                @csrf
                <div>
                    <div>
                        <label>Current Password</label>
                        <input type="password" name="current_password" required>
                    </div>
                    <div>
                        <label>New Password</label>
                        <input type="password" name="password" required>
                    </div>
                    <div>
                        <label>Confirm Password</label>
                        <input type="password" name="password_confirmation" required>
                    </div>
                </div>
                <button type="submit"> Change Password
                </button>
            </form>
        </div>

        <div>
            <h3>Upload Photo</h3>
            <form method="POST" action="{{ route('profile.photo') }}" enctype="multipart/form-data">
                @csrf
                <div>
                    <input type="file" name="photo" accept="image/*" required>
                </div>
                <button type="submit"> Upload
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
