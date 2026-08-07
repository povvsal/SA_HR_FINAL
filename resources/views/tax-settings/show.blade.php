@extends('layouts.app')

@section('header', 'Tax Bracket')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Tax Bracket: {{ $taxSetting->name }}</h1>
        <div class="flex gap-3">
            <a href="{{ route('tax-settings.edit', $taxSetting->id) }}" class="btn-secondary">Edit</a>
            <a href="{{ route('tax-settings.index') }}" class="btn-secondary">Back</a>
        </div>
    </div>

    <div class="card p-6">
        <h3 class="mb-4 text-lg font-semibold text-gray-800">Tax Bracket Information</h3>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <label class="form-label">Name</label>
                <p class="text-gray-800">{{ $taxSetting->name }}</p>
            </div>
            <div>
                <label class="form-label">Order</label>
                <p class="text-gray-800">{{ $taxSetting->order }}</p>
            </div>
            <div>
                <label class="form-label">Min Salary</label>
                <p class="text-gray-800">${{ number_format($taxSetting->min_salary, 2) }}</p>
            </div>
            <div>
                <label class="form-label">Max Salary</label>
                <p class="text-gray-800">{{ $taxSetting->max_salary ? '$' . number_format($taxSetting->max_salary, 2) : 'Unlimited' }}</p>
            </div>
            <div>
                <label class="form-label">Tax Rate (%)</label>
                <p class="text-gray-800">{{ $taxSetting->tax_rate }}%</p>
            </div>
            <div>
                <label class="form-label">Fixed Amount</label>
                <p class="text-gray-800">${{ number_format($taxSetting->fixed_amount, 2) }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
