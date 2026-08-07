@extends('layouts.app')

@section('header', 'Tax Settings')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Tax Settings</h1>
        <a href="{{ route('tax-settings.create') }}" class="btn-primary">Add Tax Bracket</a>
    </div>

    <div class="card">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th class="table-th">Order</th>
                        <th class="table-th">Name</th>
                        <th class="table-th">Min Salary</th>
                        <th class="table-th">Max Salary</th>
                        <th class="table-th">Tax Rate (%)</th>
                        <th class="table-th">Fixed Amount</th>
                        <th class="table-th text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($taxSettings as $setting)
                        <tr>
                            <td class="table-td">{{ $setting->order }}</td>
                            <td class="table-td font-medium text-gray-800">{{ $setting->name }}</td>
                            <td class="table-td">${{ number_format($setting->min_salary, 2) }}</td>
                            <td class="table-td">{{ $setting->max_salary ? '$' . number_format($setting->max_salary, 2) : 'Unlimited' }}</td>
                            <td class="table-td">{{ $setting->tax_rate }}%</td>
                            <td class="table-td">${{ number_format($setting->fixed_amount, 2) }}</td>
                            <td class="table-td text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('tax-settings.show', $setting->id) }}" class="text-sm text-primary-600 hover:underline">View</a>
                                    <a href="{{ route('tax-settings.edit', $setting->id) }}" class="text-sm text-gray-600 hover:text-primary-600">Edit</a>
                                    <form method="POST" action="{{ route('tax-settings.destroy', $setting->id) }}"
                                        onsubmit="return confirm('Are you sure?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-sm text-danger-600 hover:text-danger-700">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="table-td text-center text-gray-500">No tax settings found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
