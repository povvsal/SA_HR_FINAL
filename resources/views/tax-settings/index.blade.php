@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">Tax Settings</h1>
        <a href="{{ route('tax-settings.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
            Add Tax Bracket
        </a>
    </div>

    <div class="bg-white rounded-lg shadow border border-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Min Salary</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Max Salary</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Tax Rate (%)</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Fixed Amount</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($taxSettings as $setting)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $setting->order }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $setting->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right">${{ number_format($setting->min_salary, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right">${{ $setting->max_salary ? number_format($setting->max_salary, 2) : 'Unlimited' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right">{{ $setting->tax_rate }}%</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right">${{ number_format($setting->fixed_amount, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right space-x-1">
                            <a href="{{ route('tax-settings.show', $setting->id) }}" class="text-blue-600 hover:text-blue-900 text-sm">View</a>
                            <a href="{{ route('tax-settings.edit', $setting->id) }}" class="text-indigo-600 hover:text-indigo-900 text-sm">Edit</a>
                            <form method="POST" action="{{ route('tax-settings.destroy', $setting->id) }}" class="inline-block"
                                onsubmit="return confirm('Are you sure?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 text-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-4 text-center text-gray-500">No tax settings found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
