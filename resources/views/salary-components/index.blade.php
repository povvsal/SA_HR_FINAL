@extends('layouts.app')

@section('header', 'Salary Components')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Salary Components</h1>
        <a href="{{ route('salary-components.create') }}" class="btn-primary">Add Component</a>
    </div>

    <div class="card p-6">
        <form method="GET" class="grid grid-cols-1 gap-4 sm:grid-cols-5">
            <div class="sm:col-span-2">
                <select name="employee_id" class="form-input">
                    <option value="">All Employees</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="type" class="form-input">
                    <option value="">All Types</option>
                    <option value="allowance" {{ request('type') == 'allowance' ? 'selected' : '' }}>Allowance</option>
                    <option value="deduction" {{ request('type') == 'deduction' ? 'selected' : '' }}>Deduction</option>
                    <option value="bonus" {{ request('type') == 'bonus' ? 'selected' : '' }}>Bonus</option>
                    <option value="overtime" {{ request('type') == 'overtime' ? 'selected' : '' }}>Overtime</option>
                </select>
            </div>
            <div>
                <input type="number" name="month" placeholder="Month (1-12)" value="{{ request('month') }}" class="form-input">
            </div>
            <div class="flex items-end">
                <button type="submit" class="btn-secondary w-full">Apply Filters</button>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th class="table-th">Type</th>
                        <th class="table-th">Name</th>
                        <th class="table-th">Employee</th>
                        <th class="table-th">Amount</th>
                        <th class="table-th">Period</th>
                        <th class="table-th">Taxable</th>
                        <th class="table-th text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($components as $comp)
                        <tr>
                            <td class="table-td">
                                <span class="status-badge
                                    @if($comp->type == 'allowance') bg-success-100 text-success-800
                                    @elseif($comp->type == 'deduction') bg-danger-100 text-danger-800
                                    @elseif($comp->type == 'bonus') bg-warning-100 text-warning-800
                                    @else bg-primary-100 text-primary-800 @endif">
                                    {{ ucfirst($comp->type) }}
                                </span>
                            </td>
                            <td class="table-td">{{ $comp->name }}</td>
                            <td class="table-td">{{ $comp->employee?->name ?? 'N/A' }}</td>
                            <td class="table-td">${{ number_format($comp->amount, 2) }}</td>
                            <td class="table-td">
                                @if($comp->month && $comp->year)
                                    {{ $comp->month }}/{{ $comp->year }}
                                @elseif($comp->effective_from)
                                    {{ $comp->effective_from->format('Y-m-d') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="table-td">{{ $comp->is_taxable ? 'Yes' : 'No' }}</td>
                            <td class="table-td text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('salary-components.show', $comp->id) }}" class="text-sm text-primary-600 hover:underline">View</a>
                                    <a href="{{ route('salary-components.edit', $comp->id) }}" class="text-sm text-gray-600 hover:text-primary-600">Edit</a>
                                    <form method="POST" action="{{ route('salary-components.destroy', $comp->id) }}"
                                        onsubmit="return confirm('Are you sure?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-sm text-danger-600 hover:text-danger-700">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="table-td text-center text-gray-500">No salary components found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $components->links() }}
    </div>
</div>
@endsection
