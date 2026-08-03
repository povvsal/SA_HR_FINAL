@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Salary Components</h1>
        <a href="{{ route('salary-components.create') }}"> Add Component
        </a>
    </div>

    <div>
        <form method="GET">
            <select name="employee_id">
                <option value="">All Employees</option>
                @foreach($employees as $emp)
                    <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                @endforeach
            </select>
            <select name="type">
                <option value="">All Types</option>
                <option value="allowance" {{ request('type') == 'allowance' ? 'selected' : '' }}>Allowance</option>
                <option value="deduction" {{ request('type') == 'deduction' ? 'selected' : '' }}>Deduction</option>
                <option value="bonus" {{ request('type') == 'bonus' ? 'selected' : '' }}>Bonus</option>
                <option value="overtime" {{ request('type') == 'overtime' ? 'selected' : '' }}>Overtime</option>
            </select>
            <input type="number" name="month" placeholder="Month (1-12)" value="{{ request('month') }}">
            <button type="submit"> Filter
            </button>
        </form>
    </div>

    <div>
        <table>
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Name</th>
                    <th>Employee</th>
                    <th>Amount</th>
                    <th>Period</th>
                    <th>Taxable</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($components as $comp)
                    <tr>
                        <td>
                            <span>
                                {{ ucfirst($comp->type) }}
                            </span>
                        </td>
                        <td>{{ $comp->name }}</td>
                        <td>{{ $comp->employee?->name ?? 'N/A' }}</td>
                        <td>${{ number_format($comp->amount, 2) }}</td>
                        <td>
                            @if($comp->month && $comp->year)
                                {{ $comp->month }}/{{ $comp->year }}
                            @elseif($comp->effective_from)
                                {{ $comp->effective_from->format('Y-m-d') }}
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            {{ $comp->is_taxable ? 'Yes' : 'No' }}
                        </td>
                        <td>
                            <a href="{{ route('salary-components.show', $comp->id) }}">View</a>
                            <a href="{{ route('salary-components.edit', $comp->id) }}">Edit</a>
                            <form method="POST" action="{{ route('salary-components.destroy', $comp->id) }}"
                                onsubmit="return confirm('Are you sure?')">
                                @csrf @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">No salary components found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $components->links() }}
</div>
@endsection
