@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Departments</h1>
        <a href="{{ route('departments.create') }}"> Add Department
        </a>
    </div>

    <div>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Manager</th>
                    <th>Employees</th>
                    <th>Budget</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($departments as $dept)
                    <tr>
                        <td>{{ $dept->name }}</td>
                        <td>{{ $dept->manager?->name ?? 'N/A' }}</td>
                        <td>{{ $dept->employees_count }}</td>
                        <td>${{ number_format($dept->budget, 2) }}</td>
                        <td>
                            <a href="{{ route('departments.show', $dept->id) }}">View</a>
                            <a href="{{ route('departments.edit', $dept->id) }}">Edit</a>
                            <form method="POST" action="{{ route('departments.destroy', $dept->id) }}"
                                onsubmit="return confirm('Are you sure?')">
                                @csrf @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">No departments found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $departments->links() }}
</div>
@endsection
