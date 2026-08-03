@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Edit Profile</h1>
        <a href="{{ route('profile.show') }}">Back to Profile</a>
    </div>

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PUT')

        <div>
            <div>
                <label>Full Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}">
                @error('name') <p>{{ $message }}</p> @enderror
            </div>

            <div>
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}">
                @error('email') <p>{{ $message }}</p> @enderror
            </div>

            <div>
                <label>Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}">
            </div>

            <div>
                <label>Date of Birth</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $user->date_of_birth?->format('Y-m-d')) }}">
            </div>

            <div>
                <label>Gender</label>
                <select name="gender">
                    <option value="">Select Gender</option>
                    <option value="male" {{ old('gender', $user->gender) == 'male' ? 'selected' : '' }}>Male</option>
                    <option value="female" {{ old('gender', $user->gender) == 'female' ? 'selected' : '' }}>Female</option>
                    <option value="other" {{ old('gender', $user->gender) == 'other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>

            <div>
                <label>Address</label>
                <input type="text" name="address" value="{{ old('address', $user->address) }}">
            </div>
        </div>

        <div>
            <button type="submit"> Update Profile
            </button>
        </div>
    </form>
</div>
@endsection
