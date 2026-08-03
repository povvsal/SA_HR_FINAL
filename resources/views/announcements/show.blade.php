@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>{{ $announcement->title }}</h1>
        <a href="{{ route('announcements.index') }}">Back</a>
    </div>

    <div>
        <div>
            <div>
                <h3>{{ $announcement->title }}</h3>
                <p>
                    <span>
                        {{ $announcement->is_active ? 'Active' : 'Inactive' }}
                    </span>
                    <span>
                        {{ ucfirst($announcement->audience) }}
                    </span>
                </p>
                <p>Published: {{ $announcement->published_at?->format('Y-m-d H:i') ?? 'Not published' }}</p>
            </div>
            <a href="{{ route('announcements.edit', $announcement->id) }}">Edit</a>
        </div>

        <div>
            {!! nl2br(e($announcement->content)) !!}
        </div>
    </div>
</div>
@endsection
