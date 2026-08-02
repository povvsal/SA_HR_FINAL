@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">My Profile</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow border border-gray-200 p-6 text-center">
            @if($user->photo)
                <img src="{{ asset('storage/' . $user->photo) }}" alt="Profile" class="w-32 h-32 rounded-full mx-auto object-cover">
            @else
                <div class="w-32 h-32 bg-gray-300 rounded-full mx-auto flex items-center justify-center">
                    <span class="text-4xl font-medium text-gray-600">{{ substr($user->name, 0, 1) }}</span>
                </div>
            @endif
            <h2 class="text-xl font-semibold mt-4">{{ $user->name }}</h2>
            <p class="text-gray-600">{{ $user->position?->title ?? 'N/A' }}</p>
            <p class="text-sm text-gray-500">{{ $user->department?->name ?? 'N/A' }}</p>
            <a href="{{ route('profile.edit') }}" class="inline-block mt-4 bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                Edit Profile
            </a>
        </div>

        <div class="lg:col-span-2 bg-white rounded-lg shadow border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Personal Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-sm font-medium text-gray-500">Full Name</label>
                    <p class="text-gray-900">{{ $user->name }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500">Email</label>
                    <p class="text-gray-900">{{ $user->email }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500">Employee ID</label>
                    <p class="text-gray-900">{{ $user->employee_id ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500">Role</label>
                    <p class="text-gray-900">{{ ucfirst($user->role) }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500">Phone</label>
                    <p class="text-gray-900">{{ $user->phone ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500">Date of Birth</label>
                    <p class="text-gray-900">{{ $user->date_of_birth?->format('Y-m-d') ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500">Gender</label>
                    <p class="text-gray-900">{{ ucfirst($user->gender ?? 'N/A') }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500">Hire Date</label>
                    <p class="text-gray-900">{{ $user->hire_date?->format('Y-m-d') ?? 'N/A' }}</p>
                </div>
                <div class="md:col-span-2">
                    <label class="text-sm font-medium text-gray-500">Address</label>
                    <p class="text-gray-900">{{ $user->address ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500">Employment Status</label>
                    <p class="text-gray-900">{{ ucfirst($user->employment_status) }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500">Base Salary</label>
                    <p class="text-gray-900">${{ number_format($user->base_salary, 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Change Password</h3>
            <form method="POST" action="{{ route('profile.password') }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Current Password</label>
                        <input type="password" name="current_password" required
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">New Password</label>
                        <input type="password" name="password" required
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Confirm Password</label>
                        <input type="password" name="password_confirmation" required
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
                <button type="submit" class="mt-4 bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                    Change Password
                </button>
            </form>
        </div>

        <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Upload Photo</h3>
            <form method="POST" action="{{ route('profile.photo') }}" enctype="multipart/form-data">
                @csrf
                <div class="space-y-4">
                    <input type="file" name="photo" accept="image/*" required
                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700">
                </div>
                <button type="submit" class="mt-4 bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                    Upload
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
