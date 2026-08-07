@extends('layouts.app')

@section('header', 'My Profile')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">My Profile</h1>
        <a href="{{ route('profile.edit') }}" class="btn-secondary">Edit Profile</a>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div>
            <div class="card p-6 text-center">
                <div class="avatar-lg mx-auto mb-4">
                    @if($user->photo)
                        <img src="{{ asset('storage/' . $user->photo) }}" alt="Profile" class="h-full w-full rounded-full object-cover">
                    @else
                        <div class="flex h-full w-full items-center justify-center rounded-full bg-primary-600 text-white">{{ substr($user->name, 0, 1) }}</div>
                    @endif
                </div>
                <h2 class="text-xl font-bold text-gray-800">{{ $user->name }}</h2>
                <p class="text-gray-600">{{ $user->position?->title ?? 'N/A' }}</p>
                <p class="text-sm text-gray-500">{{ $user->department?->name ?? 'N/A' }}</p>
                <a href="{{ route('profile.edit') }}" class="btn-secondary mt-3 w-full">Edit Profile</a>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-6">
            <div class="card p-6">
                <h3 class="mb-4 text-lg font-semibold text-gray-800">Personal Information</h3>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="form-label">Full Name</label>
                        <p class="text-gray-800">{{ $user->name }}</p>
                    </div>
                    <div>
                        <label class="form-label">Email</label>
                        <p class="text-gray-800">{{ $user->email }}</p>
                    </div>
                    <div>
                        <label class="form-label">Employee ID</label>
                        <p class="text-gray-800">{{ $user->employee_id ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="form-label">Role</label>
                        <p class="text-gray-800">{{ ucfirst($user->role) }}</p>
                    </div>
                    <div>
                        <label class="form-label">Phone</label>
                        <p class="text-gray-800">{{ $user->phone ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="form-label">Date of Birth</label>
                        <p class="text-gray-800">{{ $user->date_of_birth?->format('Y-m-d') ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="form-label">Gender</label>
                        <p class="text-gray-800">{{ ucfirst($user->gender ?? 'N/A') }}</p>
                    </div>
                    <div>
                        <label class="form-label">Hire Date</label>
                        <p class="text-gray-800">{{ $user->hire_date?->format('Y-m-d') ?? 'N/A' }}</p>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="form-label">Address</label>
                        <p class="text-gray-800">{{ $user->address ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="form-label">Employment Status</label>
                        <p class="text-gray-800">{{ ucfirst($user->employment_status) }}</p>
                    </div>
                    <div>
                        <label class="form-label">Base Salary</label>
                        <p class="text-gray-800">${{ number_format($user->base_salary, 2) }}</p>
                    </div>
                </div>
            </div>

            <div class="card p-6">
                <h3 class="mb-4 text-lg font-semibold text-gray-800">Change Password</h3>
                <form method="POST" action="{{ route('profile.password') }}" id="password-form">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="form-label">Current Password</label>
                            <input type="password" name="current_password" required class="form-input @error('current_password') border-danger-500 @enderror">
                            @error('current_password') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label">New Password</label>
                            <input type="password" name="password" required class="form-input @error('password') border-danger-500 @enderror">
                            @error('password') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="password_confirmation" required class="form-input">
                        </div>
                    </div>
                </form>
                <div class="flex justify-end mt-4">
                    <button type="submit" form="password-form" class="btn-primary">Change Password</button>
                </div>
            </div>

            <div class="card p-6">
                <h3 class="mb-4 text-lg font-semibold text-gray-800">Upload Photo</h3>
                <form method="POST" action="{{ route('profile.photo') }}" enctype="multipart/form-data" id="photo-form">
                    @csrf
                    <div>
                        <input type="file" name="photo" accept="image/*" required class="file-input">
                        @error('photo') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                </form>
                <div class="flex justify-end mt-4">
                    <button type="submit" form="photo-form" class="btn-primary">Upload</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
