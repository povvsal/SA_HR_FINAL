@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>{{ $department->name }}</h1>
        <div>
            <a href="{{ route('departments.edit', $department->id) }}">Edit</a>
            <a href="{{ route('departments.index') }}">Back</a>
        </div>
    </div>

    <div>
        <h3>Department Information</h3>
        <div>
            <div>
                <label>Name</label>
                <p>{{ $department->name }}</p>
            </div>
            <div>
                <label>Manager</label>
                <p>{{ $department->manager?->name ?? 'N/A' }}</p>
            </div>
            <div>
                <label>Budget</label>
                <p>${{ number_format($department->budget, 2) }}</p>
            </div>
            <div>
                <label>Description</label>
                <p>{{ $department->description ?? 'N/A' }}</p>
            </div>
        </div>
    </div>

    @if($department->positions && $department->positions->isNotEmpty())
        <div>
            <h3>Positions</h3>
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Employees</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($department->positions as $pos)
                        <tr>
                            <td>{{ $pos->title }}</td>
                            <td>{{ $pos->employees->count() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div>
        <h3>Employees ({{ $employees->count() }})</h3>
        @if($employees->isEmpty())
            <p>No employees in this department.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Position</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($employees as $emp)
                        <tr>
                            <td>{{ $emp->name }}</td>
                            <td>{{ $emp->position?->title ?? 'N/A' }}</td>
                            <td>{{ $emp->email }}</td>
                            <td>
                                <form method="POST" action="{{ route('departments.transfer') }}">
                                    @csrf
                                    <input type="hidden" name="employee_id" value="{{ $emp->id }}">
                                    <select name="department_id" onchange="this.form.submit()">
                                        <option value="{{ $department->id }}" selected>Current: {{ $department->name }}</option>
                                        @foreach(\App\Models\Department::all() as $d)
                                            @if($d->id !== $department->id)
                                                <option value="{{ $d->id }}">{{ $d->name }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
