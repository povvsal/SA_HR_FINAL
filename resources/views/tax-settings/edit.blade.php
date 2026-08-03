@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Edit Tax Bracket</h1>
        <a href="{{ route('tax-settings.index') }}">Back</a>
    </div>

    <form method="POST" action="{{ route('tax-settings.update', $taxSetting->id) }}">
        @csrf
        @method('PUT')

        <div>
            <div>
                <label>Name *</label>
                <input type="text" name="name" value="{{ old('name', $taxSetting->name) }}" required>
            </div>

            <div>
                <label>Order</label>
                <input type="number" name="order" value="{{ old('order', $taxSetting->order) }}" min="0">
            </div>

            <div>
                <label>Min Salary *</label>
                <input type="number" name="min_salary" value="{{ old('min_salary', $taxSetting->min_salary) }}" step="0.01" required>
            </div>

            <div>
                <label>Max Salary</label>
                <input type="number" name="max_salary" value="{{ old('max_salary', $taxSetting->max_salary) }}" step="0.01">
                <span>Leave empty for unlimited</span>
            </div>

            <div>
                <label>Tax Rate (%)</label>
                <input type="number" name="tax_rate" value="{{ old('tax_rate', $taxSetting->tax_rate) }}" step="0.01">
            </div>

            <div>
                <label>Fixed Amount</label>
                <input type="number" name="fixed_amount" value="{{ old('fixed_amount', $taxSetting->fixed_amount) }}" step="0.01">
            </div>
        </div>

        <div>
            <button type="submit">Update</button>
        </div>
    </form>
</div>
@endsection
