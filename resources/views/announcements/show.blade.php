@extends('layouts.app')

@section('header', 'Announcement')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <h1 class="text-2xl font-bold text-gray-800">{{ $announcement->title }}</h1>
            <a href="{{ route('announcements.edit', $announcement->id) }}" class="btn-secondary">Edit</a>
            <a href="{{ route('announcements.index') }}" class="btn-secondary">Back</a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <div class="card p-8">
                <div class="mb-6 flex items-center gap-4">
                    <div>
                        <h3 class="text-xl font-semibold text-gray-800">{{ $announcement->title }}</h3>
                        <p class="mt-1 flex items-center gap-3 text-sm text-gray-500">
                            <span class="status-badge
                                @if($announcement->is_active) bg-success-100 text-success-800
                                @else bg-danger-100 text-danger-800 @endif">
                                {{ $announcement->is_active ? 'Active' : 'Inactive' }}
                            </span>
                            <span>{{ ucfirst($announcement->audience) }} audience</span>
                        </p>
                        <p class="mt-1 text-sm text-gray-400">
                            Published: {{ $announcement->published_at?->format('Y-m-d H:i') ?? 'Not published' }}
                        </p>
                    </div>
                </div>

                <div class="whitespace-pre-wrap break-words text-gray-700">
                    {!! nl2br(e($announcement->content)) !!}
                </div>
            </div>
        </div>

        <div>
            <div class="card p-6">
                <h3 class="mb-4 text-lg font-semibold text-gray-800">Actions</h3>
                <div class="flex flex-col gap-3">
                    <a href="{{ route('announcements.edit', $announcement->id) }}" class="btn-secondary w-full">Edit Announcement</a>
                    <form method="POST" action="{{ route('announcements.destroy', $announcement->id) }}"
                        onsubmit="return confirm('Are you sure?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-danger w-full">Delete Announcement</button>
                    </form>
                    <a href="{{ route('announcements.index') }}" class="btn-secondary w-full">Back to List</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
