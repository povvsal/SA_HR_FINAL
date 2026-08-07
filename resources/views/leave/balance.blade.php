@extends('layouts.app')

@section('header', 'My Leave Balance')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">My Leave Balance</h1>
            <p class="mt-1 text-sm text-gray-600">{{ $year }}</p>
        </div>
    </div>

    <div class="card p-6">
        <form method="GET" class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <label class="form-label">Year</label>
                <input type="number" name="year" value="{{ $year }}" class="form-input">
            </div>
            <div class="flex items-end">
                <button type="submit" class="btn-secondary w-full">View</button>
            </div>
        </form>
    </div>

    @if($balances->isEmpty())
        <div class="card p-6">
            <p class="text-sm text-gray-500">No leave balance records for {{ $year }}.</p>
        </div>
    @else
        <div class="card">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="table-th">Leave Type</th>
                            <th class="table-th">Total</th>
                            <th class="table-th">Used</th>
                            <th class="table-th">Remaining</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($balances as $balance)
                            <tr>
                                <td class="table-td">{{ $balance->leaveType->name }}</td>
                                <td class="table-td">{{ $balance->total_days }}</td>
                                <td class="table-td">{{ $balance->used_days }}</td>
                                <td class="table-td">
                                    <span class="font-semibold text-success-600">{{ $balance->remaining_days }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="card">
        <h3 class="table-th text-lg font-semibold text-gray-800">All Leave Types</h3>
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th class="table-th">Type</th>
                        <th class="table-th">Default Days</th>
                        <th class="table-th">Paid</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($leaveTypes as $type)
                        @php
                            $balance = $balances->where('leave_type_id', $type->id)->first();
                        @endphp
                        <tr>
                            <td class="table-td">{{ $type->name }}</td>
                            <td class="table-td">{{ $type->default_days }}</td>
                            <td class="table-td">{{ $type->is_paid ? 'Yes' : 'No' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
