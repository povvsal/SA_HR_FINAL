@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Tax Bracket: {{ $taxSetting->name }}</h1>
        <a href="{{ route('tax-settings.index') }}">Back</a>
    </div>

    <div>
        <div>
            <div>
                <label>Name</label>
                <p>{{ $taxSetting->name }}</p>
            </div>
            <div>
                <label>Order</label>
                <p>{{ $taxSetting->order }}</p>
            </div>
            <div>
                <label>Min Salary</label>
                <p>${{ number_format($taxSetting->min_salary, 2) }}</p>
            </div>
            <div>
                <label>Max Salary</label>
                <p>{{ $taxSetting->max_salary ? '$' . number_format($taxSetting->max_salary, 2) : 'Unlimited' }}</p>
            </div>
            <div>
                <label>Tax Rate (%)</label>
                <p>{{ $taxSetting->tax_rate }}%</p>
            </div>
            <div>
                <label>Fixed Amount</label>
                <p>${{ number_format($taxSetting->fixed_amount, 2) }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
