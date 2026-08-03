@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Salary Component #{{ $salaryComponent->id }}</h1>
        <a href="{{ route('salary-components.index') }}">Back</a>
    </div>

    <div>
        <div>
            <div>
                <label>Type</label>
                <p>{{ ucfirst($salaryComponent->type) }}</p>
            </div>
            <div>
                <label>Name</label>
                <p>{{ $salaryComponent->name }}</p>
            </div>
            <div>
                <label>Employee</label>
                <p>{{ $salaryComponent->employee?->name ?? 'N/A' }}</p>
            </div>
            <div>
                <label>Amount</label>
                <p>${{ number_format($salaryComponent->amount, 2) }}</p>
            </div>
            <div>
                <label>Is Taxable</label>
                <p>{{ $salaryComponent->is_taxable ? 'Yes' : 'No' }}</p>
            </div>
            <div>
                <label>Period</label>
                <p>
                    @if($salaryComponent->month && $salaryComponent->year)
                        {{ $salaryComponent->month }}/{{ $salaryComponent->year }}
                    @elseif($salaryComponent->effective_from)
                        From {{ $salaryComponent->effective_from->format('Y-m-d') }}
                        @if($salaryComponent->effective_to)
                            to {{ $salaryComponent->effective_to->format('Y-m-d') }}
                        @endif
                    @else N/A
                    @endif
                </p>
            </div>
            @if($salaryComponent->notes)
                <div>
                    <label>Notes</label>
                    <p>{{ $salaryComponent->notes }}</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
