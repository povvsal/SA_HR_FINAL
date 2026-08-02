@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">Tax Bracket: {{ $taxSetting->name }}</h1>
        <a href="{{ route('tax-settings.index') }}" class="text-gray-600 hover:text-gray-900">Back</a>
    </div>

    <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="text-sm font-medium text-gray-500">Name</label>
                <p class="text-gray-900">{{ $taxSetting->name }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Order</label>
                <p class="text-gray-900">{{ $taxSetting->order }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Min Salary</label>
                <p class="text-gray-900">${{ number_format($taxSetting->min_salary, 2) }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Max Salary</label>
                <p class="text-gray-900">{{ $taxSetting->max_salary ? '$' . number_format($taxSetting->max_salary, 2) : 'Unlimited' }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Tax Rate (%)</label>
                <p class="text-gray-900">{{ $taxSetting->tax_rate }}%</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Fixed Amount</label>
                <p class="text-gray-900">${{ number_format($taxSetting->fixed_amount, 2) }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
