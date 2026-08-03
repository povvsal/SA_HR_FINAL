@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Positions</h1>
        <a href="{{ route('positions.create') }}"> Add Position
        </a>
    </div>

    <form method="GET">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search positions...">
        <select name="department_id">
            <option value="">All Departments</option>
            @foreach(\App\Models\Department::all() as $dept)
                <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
            @endforeach
        </select>
        <button type="submit">Filter</button>
    </form>

    <div>
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Department</th>
                    <th>Employees</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($positions as $pos)
                    <tr>
                        <td>{{ $pos->title }}</td>
                        <td>{{ $pos->department?->name ?? 'N/A' }}</td>
                        <td>{{ $pos->employees->count() }}</td>
                        <td>
                            <a href="{{ route('positions.show', $pos->id) }}">View</a>
                            <a href="{{ route('positions.edit', $pos->id) }}">Edit</a>
                            <form method="POST" action="{{ route('positions.destroy', $pos->id) }}"
                                onsubmit="return confirm('Are you sure?')">
                                @csrf @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">No positions found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $positions->links() }}
</div>
@endsection
