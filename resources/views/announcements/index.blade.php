@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Announcements</h1>
        <a href="{{ route('announcements.create') }}"> New Announcement
        </a>
    </div>

    <div>
        <form method="GET">
            <select name="is_active">
                <option value="">All</option>
                <option value="1" {{ request('is_active') == '1' ? 'selected' : '' }}>Active</option>
                <option value="0" {{ request('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
            </select>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search announcements...">
            <button type="submit"> Filter
            </button>
        </form>
    </div>

    <div>
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Audience</th>
                    <th>Published</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($announcements as $announcement)
                    <tr>
                        <td>{{ $announcement->title }}</td>
                        <td>{{ ucfirst($announcement->audience) }}</td>
                        <td>{{ $announcement->published_at?->format('Y-m-d') ?? 'N/A' }}</td>
                        <td>
                            <span>
                                {{ $announcement->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('announcements.show', $announcement->id) }}">View</a>
                            <a href="{{ route('announcements.edit', $announcement->id) }}">Edit</a>
                            <form method="POST" action="{{ route('announcements.destroy', $announcement->id) }}"
                                onsubmit="return confirm('Are you sure?')">
                                @csrf @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">No announcements found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $announcements->links() }}
</div>
@endsection
