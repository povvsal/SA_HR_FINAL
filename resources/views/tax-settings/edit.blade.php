@extends('layouts.app')

@section('header', 'Edit Tax Bracket')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Edit Tax Bracket</h1>
        <a href="{{ route('tax-settings.index') }}" class="btn-secondary">Back</a>
    </div>

    <div class="card p-6">
        <form method="POST" action="{{ route('tax-settings.update', $taxSetting->id) }}" id="tax-form">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" value="{{ old('name', $taxSetting->name) }}" required class="form-input @error('name') border-danger-500 @enderror">
                    @error('name') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Order</label>
                    <input type="number" name="order" value="{{ old('order', $taxSetting->order) }}" min="0" class="form-input">
                </div>

                <div>
                    <label class="form-label">Min Salary *</label>
                    <input type="number" name="min_salary" value="{{ old('min_salary', $taxSetting->min_salary) }}" step="0.01" required class="form-input @error('min_salary') border-danger-500 @enderror">
                    @error('min_salary') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Max Salary</label>
                    <input type="number" name="max_salary" value="{{ old('max_salary', $taxSetting->max_salary) }}" step="0.01" class="form-input">
                    <span class="text-xs text-gray-500">Leave empty for unlimited</span>
                </div>

                <div>
                    <label class="form-label">Tax Rate (%)</label>
                    <input type="number" name="tax_rate" value="{{ old('tax_rate', $taxSetting->tax_rate) }}" step="0.01" class="form-input">
                </div>

                <div>
                    <label class="form-label">Fixed Amount</label>
                    <input type="number" name="fixed_amount" value="{{ old('fixed_amount', $taxSetting->fixed_amount) }}" step="0.01" class="form-input">
                </div>
            </div>
        </form>
    </div>

    <div class="flex justify-end">
        <button type="submit" form="tax-form" class="btn-primary">Update</button>
    </div>
</div>
@endsection
