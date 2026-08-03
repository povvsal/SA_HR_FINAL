@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Edit Salary Component</h1>
        <a href="{{ route('salary-components.index') }}">Back</a>
    </div>

    <form method="POST" action="{{ route('salary-components.update', $salaryComponent->id) }}">
        @csrf
        @method('PUT')

        <div>
            <div>
                <label>Type *</label>
                <select name="type" required>
                    <option value="allowance" {{ old('type', $salaryComponent->type) == 'allowance' ? 'selected' : '' }}>Allowance</option>
                    <option value="deduction" {{ old('type', $salaryComponent->type) == 'deduction' ? 'selected' : '' }}>Deduction</option>
                    <option value="bonus" {{ old('type', $salaryComponent->type) == 'bonus' ? 'selected' : '' }}>Bonus</option>
                    <option value="overtime" {{ old('type', $salaryComponent->type) == 'overtime' ? 'selected' : '' }}>Overtime</option>
                </select>
            </div>

            <div>
                <label>Employee *</label>
                <select name="employee_id" required>
                    <option value="">Select Employee</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ old('employee_id', $salaryComponent->employee_id) == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Name *</label>
                <input type="text" name="name" value="{{ old('name', $salaryComponent->name) }}" required>
            </div>

            <div>
                <label>Amount *</label>
                <input type="number" name="amount" value="{{ old('amount', $salaryComponent->amount) }}" step="0.01" required>
            </div>

            <div>
                <input type="checkbox" name="is_taxable" value="1" {{ old('is_taxable', $salaryComponent->is_taxable) ? 'checked' : '' }}
                    id="is_taxable">
                <label for="is_taxable">Is Taxable</label>
            </div>

            <div>
                <label>Month</label>
                <input type="number" name="month" value="{{ old('month', $salaryComponent->month) }}" min="1" max="12">
            </div>

            <div>
                <label>Year</label>
                <input type="number" name="year" value="{{ old('year', $salaryComponent->year) }}" min="1900" max="2100">
            </div>

            <div>
                <label>Effective From</label>
                <input type="date" name="effective_from" value="{{ old('effective_from', $salaryComponent->effective_from?->format('Y-m-d')) }}">
            </div>

            <div>
                <label>Effective To</label>
                <input type="date" name="effective_to" value="{{ old('effective_to', $salaryComponent->effective_to?->format('Y-m-d')) }}">
            </div>

            <div>
                <label>Notes</label>
                <textarea name="notes" rows="2">{{ old('notes', $salaryComponent->notes) }}</textarea>
            </div>
        </div>

        <div>
            <button type="submit">Update</button>
        </div>
    </form>
</div>
@endsection
