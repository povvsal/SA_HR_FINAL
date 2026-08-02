@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">My Leave Balance</h1>
        <span class="text-gray-500">{{ $year }}</span>
    </div>

    <form method="GET" class="bg-white rounded-lg shadow border border-gray-200 p-4">
        <div class="flex items-end space-x-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Year</label>
                <input type="number" name="year" value="{{ $year }}"
                    class="block w-24 px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                View
            </button>
        </div>
    </form>

    @if($balances->isEmpty())
        <div class="bg-white rounded-lg shadow border border-gray-200 p-6 text-center">
            <p class="text-gray-500">No leave balance records for {{ $year }}.</p>
        </div>
    @else
        <div class="bg-white rounded-lg shadow border border-gray-200 overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Leave Type</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Used</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Remaining</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($balances as $balance)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $balance->leaveType->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-gray-900">{{ $balance->total_days }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-gray-900">{{ $balance->used_days }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <span class="font-semibold {{ $balance->remaining_days > 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $balance->remaining_days }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">All Leave Types</h3>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Default Days</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Paid</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($leaveTypes as $type)
                    @php
                        $balance = $balances->where('leave_type_id', $type->id)->first();
                    @endphp
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900">{{ $type->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-gray-900">{{ $type->default_days }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            {{ $type->is_paid ? 'Yes' : 'No' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
