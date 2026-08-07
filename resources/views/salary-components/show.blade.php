@extends('layouts.app')

@section('header', 'Salary Component')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Salary Component #{{ $salaryComponent->id }}</h1>
        <div class="flex gap-3">
            <a href="{{ route('salary-components.edit', $salaryComponent->id) }}" class="btn-secondary">Edit</a>
            <a href="{{ route('salary-components.index') }}" class="btn-secondary">Back</a>
        </div>
    </div>

    <div class="card p-6">
        <h3 class="mb-4 text-lg font-semibold text-gray-800">Component Information</h3>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <label class="form-label">Type</label>
                <p class="text-gray-800">
                    <span class="status-badge
                        @if($salaryComponent->type == 'allowance') bg-success-100 text-success-800
                        @elseif($salaryComponent->type == 'deduction') bg-danger-100 text-danger-800
                        @elseif($salaryComponent->type == 'bonus') bg-warning-100 text-warning-800
                        @else bg-primary-100 text-primary-800 @endif">
                        {{ ucfirst($salaryComponent->type) }}
                    </span>
                </p>
            </div>
            <div>
                <label class="form-label">Name</label>
                <p class="text-gray-800">{{ $salaryComponent->name }}</p>
            </div>
            <div>
                <label class="form-label">Employee</label>
                <p class="text-gray-800">{{ $salaryComponent->employee?->name ?? 'N/A' }}</p>
            </div>
            <div>
                <label class="form-label">Amount</label>
                <p class="text-gray-800">${{ number_format($salaryComponent->amount, 2) }}</p>
            </div>
            <div>
                <label class="form-label">Is Taxable</label>
                <p class="text-gray-800">{{ $salaryComponent->is_taxable ? 'Yes' : 'No' }}</p>
            </div>
            <div class="lg:col-span-3">
                <label class="form-label">Period</label>
                <p class="text-gray-800">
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
                <div class="lg:col-span-3">
                    <label class="form-label">Notes</label>
                    <p class="text-gray-800">{{ $salaryComponent->notes }}</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
