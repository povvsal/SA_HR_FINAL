@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Tax Settings</h1>
        <a href="{{ route('tax-settings.create') }}"> Add Tax Bracket
        </a>
    </div>

    <div>
        <table>
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Name</th>
                    <th>Min Salary</th>
                    <th>Max Salary</th>
                    <th>Tax Rate (%)</th>
                    <th>Fixed Amount</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($taxSettings as $setting)
                    <tr>
                        <td>{{ $setting->order }}</td>
                        <td>{{ $setting->name }}</td>
                        <td>${{ number_format($setting->min_salary, 2) }}</td>
                        <td>${{ $setting->max_salary ? number_format($setting->max_salary, 2) : 'Unlimited' }}</td>
                        <td>{{ $setting->tax_rate }}%</td>
                        <td>${{ number_format($setting->fixed_amount, 2) }}</td>
                        <td>
                            <a href="{{ route('tax-settings.show', $setting->id) }}">View</a>
                            <a href="{{ route('tax-settings.edit', $setting->id) }}">Edit</a>
                            <form method="POST" action="{{ route('tax-settings.destroy', $setting->id) }}"
                                onsubmit="return confirm('Are you sure?')">
                                @csrf @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">No tax settings found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
