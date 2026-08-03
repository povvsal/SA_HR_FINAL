@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>{{ $position->title }}</h1>
        <div>
            <a href="{{ route('positions.edit', $position->id) }}">Edit</a>
            <a href="{{ route('positions.index') }}">Back</a>
        </div>
    </div>

    <div>
        <h3>Position Information</h3>
        <div>
            <div>
                <label>Title</label>
                <p>{{ $position->title }}</p>
            </div>
            <div>
                <label>Department</label>
                <p>{{ $position->department?->name ?? 'N/A' }}</p>
            </div>
            <div>
                <label>Description</label>
                <p>{{ $position->description ?? 'N/A' }}</p>
            </div>
        </div>
    </div>

    @if($position->employees && $position->employees->isNotEmpty())
        <div>
            <h3>Employees ({{ $position->employees->count() }})</h3>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($position->employees as $emp)
                        <tr>
                            <td>{{ $emp->name }}</td>
                            <td>{{ $emp->email }}</td>
                            <td>{{ ucfirst($emp->employment_status) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
