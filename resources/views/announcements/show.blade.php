@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">{{ $announcement->title }}</h1>
        <a href="{{ route('announcements.index') }}" class="text-gray-600 hover:text-gray-900">Back</a>
    </div>

    <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">{{ $announcement->title }}</h3>
                <p class="text-sm text-gray-500">
                    <span class="px-2 py-1 text-xs font-medium rounded-full {{ $announcement->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ $announcement->is_active ? 'Active' : 'Inactive' }}
                    </span>
                    <span class="px-2 py-1 text-xs font-medium rounded-full
                        @if($announcement->audience === 'all') bg-blue-100 text-blue-800
                        @elseif($announcement->audience === 'admin') bg-purple-100 text-purple-800
                        @elseif($announcement->audience === 'hr') bg-green-100 text-green-800
                        @else bg-orange-100 text-orange-800 @endif">
                        {{ ucfirst($announcement->audience) }}
                    </span>
                </p>
                <p class="text-sm text-gray-500">Published: {{ $announcement->published_at?->format('Y-m-d H:i') ?? 'Not published' }}</p>
            </div>
            <a href="{{ route('announcements.edit', $announcement->id) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
        </div>

        <div class="prose max-w-none mt-4">
            {!! nl2br(e($announcement->content)) !!}
        </div>
    </div>
</div>
@endsection
