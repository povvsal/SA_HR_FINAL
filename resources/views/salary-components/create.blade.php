@extends('layouts.app')

@section('content')
<div>
    <div>
        <h1>Add Salary Component</h1>
        <a href="{{ route('salary-components.index') }}">Back</a>
    </div>

    <form method="POST" action="{{ route('salary-components.store') }}">
        @csrf

        <div>
            <div>
                <label>Type *</label>
                <select name="type" required>
                    <option value="allowance" {{ old('type') == 'allowance' ? 'selected' : '' }}>Allowance</option>
                    <option value="deduction" {{ old('type') == 'deduction' ? 'selected' : '' }}>Deduction</option>
                    <option value="bonus" {{ old('type') == 'bonus' ? 'selected' : '' }}>Bonus</option>
                    <option value="overtime" {{ old('type') == 'overtime' ? 'selected' : '' }}>Overtime</option>
                </select>
                @error('type') <p>{{ $message }}</p> @enderror
            </div>

            <div>
                <label>Employee *</label>
                <select name="employee_id" required>
                    <option value="">Select Employee</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ old('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
            </div>

            <div>
                <label>Amount *</label>
                <input type="number" name="amount" value="{{ old('amount', 0) }}" step="0.01" required>
            </div>

            <div>
                <input type="checkbox" name="is_taxable" value="1" {{ old('is_taxable') ? 'checked' : '' }}
                    id="is_taxable">
                <label for="is_taxable">Is Taxable</label>
            </div>

            <div>
                <label>Month (optional)</label>
                <input type="number" name="month" value="{{ old('month') }}" min="1" max="12">
            </div>

            <div>
                <label>Year (optional)</label>
                <input type="number" name="year" value="{{ old('year') }}" min="1900" max="2100">
            </div>

            <div>
                <label>Effective From</label>
                <input type="date" name="effective_from" value="{{ old('effective_from') }}">
            </div>

            <div>
                <label>Effective To</label>
                <input type="date" name="effective_to" value="{{ old('effective_to') }}">
            </div>

            <div>
                <label>Notes</label>
                <textarea name="notes" rows="2">{{ old('notes') }}</textarea>
            </div>
        </div>

        <div>
            <button type="submit"> Save
            </button>
        </div>
    </form>
</div>
@endsection
