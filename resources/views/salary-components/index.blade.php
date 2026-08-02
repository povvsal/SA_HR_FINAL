@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">Salary Components</h1>
        <a href="{{ route('salary-components.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
            Add Component
        </a>
    </div>

    <div class="bg-white rounded-lg shadow border border-gray-200 p-4">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <select name="employee_id" class="px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                <option value="">All Employees</option>
                @foreach($employees as $emp)
                    <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                @endforeach
            </select>
            <select name="type" class="px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                <option value="">All Types</option>
                <option value="allowance" {{ request('type') == 'allowance' ? 'selected' : '' }}>Allowance</option>
                <option value="deduction" {{ request('type') == 'deduction' ? 'selected' : '' }}>Deduction</option>
                <option value="bonus" {{ request('type') == 'bonus' ? 'selected' : '' }}>Bonus</option>
                <option value="overtime" {{ request('type') == 'overtime' ? 'selected' : '' }}>Overtime</option>
            </select>
            <input type="number" name="month" placeholder="Month (1-12)" value="{{ request('month') }}"
                class="px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            <button type="submit" class="bg-gray-100 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-200">
                Filter
            </button>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow border border-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Employee</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Amount</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Period</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Taxable</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($components as $comp)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-medium rounded-full
                                @switch($comp->type)
                                    @case('allowance') bg-green-100 text-green-800 @break
                                    @case('deduction') bg-red-100 text-red-800 @break
                                    @case('bonus') bg-purple-100 text-purple-800 @break
                                    @case('overtime') bg-blue-100 text-blue-800 @break
                                @endswitch">
                                {{ ucfirst($comp->type) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $comp->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $comp->employee?->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900">${{ number_format($comp->amount, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            @if($comp->month && $comp->year)
                                {{ $comp->month }}/{{ $comp->year }}
                            @elseif($comp->effective_from)
                                {{ $comp->effective_from->format('Y-m-d') }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            {{ $comp->is_taxable ? 'Yes' : 'No' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right space-x-1">
                            <a href="{{ route('salary-components.show', $comp->id) }}" class="text-blue-600 hover:text-blue-900 text-sm">View</a>
                            <a href="{{ route('salary-components.edit', $comp->id) }}" class="text-indigo-600 hover:text-indigo-900 text-sm">Edit</a>
                            <form method="POST" action="{{ route('salary-components.destroy', $comp->id) }}" class="inline-block"
                                onsubmit="return confirm('Are you sure?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 text-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-4 text-center text-gray-500">No salary components found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $components->links() }}
</div>
@endsection
