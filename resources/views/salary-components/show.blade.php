@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">Salary Component #{{ $salaryComponent->id }}</h1>
        <a href="{{ route('salary-components.index') }}" class="text-gray-600 hover:text-gray-900">Back</a>
    </div>

    <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="text-sm font-medium text-gray-500">Type</label>
                <p class="text-gray-900">{{ ucfirst($salaryComponent->type) }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Name</label>
                <p class="text-gray-900">{{ $salaryComponent->name }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Employee</label>
                <p class="text-gray-900">{{ $salaryComponent->employee?->name ?? 'N/A' }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Amount</label>
                <p class="text-gray-900">${{ number_format($salaryComponent->amount, 2) }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Is Taxable</label>
                <p class="text-gray-900">{{ $salaryComponent->is_taxable ? 'Yes' : 'No' }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Period</label>
                <p class="text-gray-900">
                    @if($salaryComponent->month && $salaryComponent->year)
                        {{ $salaryComponent->month }}/{{ $salaryComponent->year }}
                    @elseif($salaryComponent->effective_from)
                        From {{ $salaryComponent->effective_from->format('Y-m-d') }}
                        @if($salaryComponent->effective_to)
                            to {{ $salaryComponent->effective_to->format('Y-m-d') }}
                        @endif
                    @else
                        N/A
                    @endif
                </p>
            </div>
            @if($salaryComponent->notes)
                <div class="md:col-span-2">
                    <label class="text-sm font-medium text-gray-500">Notes</label>
                    <p class="text-gray-900">{{ $salaryComponent->notes }}</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
