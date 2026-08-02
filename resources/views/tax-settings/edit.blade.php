@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">Edit Tax Bracket</h1>
        <a href="{{ route('tax-settings.index') }}" class="text-gray-600 hover:text-gray-900">Back</a>
    </div>

    <form method="POST" action="{{ route('tax-settings.update', $taxSetting->id) }}" class="bg-white rounded-lg shadow border border-gray-200 p-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
                <input type="text" name="name" value="{{ old('name', $taxSetting->name) }}" required
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Order</label>
                <input type="number" name="order" value="{{ old('order', $taxSetting->order) }}" min="0"
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Min Salary *</label>
                <input type="number" name="min_salary" value="{{ old('min_salary', $taxSetting->min_salary) }}" step="0.01" required
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Max Salary</label>
                <input type="number" name="max_salary" value="{{ old('max_salary', $taxSetting->max_salary) }}" step="0.01"
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                <span class="text-xs text-gray-500">Leave empty for unlimited</span>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tax Rate (%)</label>
                <input type="number" name="tax_rate" value="{{ old('tax_rate', $taxSetting->tax_rate) }}" step="0.01"
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Fixed Amount</label>
                <input type="number" name="fixed_amount" value="{{ old('fixed_amount', $taxSetting->fixed_amount) }}" step="0.01"
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>
        </div>

        <div class="flex justify-end mt-6">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">Update</button>
        </div>
    </form>
</div>
@endsection
