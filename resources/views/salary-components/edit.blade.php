@extends('layouts.app')

@section('header', 'Edit Salary Component')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Edit Salary Component</h1>
        <a href="{{ route('salary-components.index') }}" class="btn-secondary">Back</a>
    </div>

    <div class="card p-6">
        <form method="POST" action="{{ route('salary-components.update', $salaryComponent->id) }}" id="component-form">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <label class="form-label">Type *</label>
                    <select name="type" required class="form-input @error('type') border-danger-500 @enderror">
                        <option value="allowance" {{ old('type', $salaryComponent->type) == 'allowance' ? 'selected' : '' }}>Allowance</option>
                        <option value="deduction" {{ old('type', $salaryComponent->type) == 'deduction' ? 'selected' : '' }}>Deduction</option>
                        <option value="bonus" {{ old('type', $salaryComponent->type) == 'bonus' ? 'selected' : '' }}>Bonus</option>
                        <option value="overtime" {{ old('type', $salaryComponent->type) == 'overtime' ? 'selected' : '' }}>Overtime</option>
                    </select>
                    @error('type') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Employee *</label>
                    <select name="employee_id" required class="form-input @error('employee_id') border-danger-500 @enderror">
                        <option value="">Select Employee</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}" {{ old('employee_id', $salaryComponent->employee_id) == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                        @endforeach
                    </select>
                    @error('employee_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" value="{{ old('name', $salaryComponent->name) }}" required class="form-input @error('name') border-danger-500 @enderror">
                    @error('name') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Amount *</label>
                    <input type="number" name="amount" value="{{ old('amount', $salaryComponent->amount) }}" step="0.01" required class="form-input @error('amount') border-danger-500 @enderror">
                    @error('amount') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="is_taxable" value="1" {{ old('is_taxable', $salaryComponent->is_taxable) ? 'checked' : '' }} id="is_taxable" class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                        <label for="is_taxable" class="text-sm text-gray-700">Is Taxable</label>
                    </div>
                </div>

                <div>
                    <label class="form-label">Month</label>
                    <input type="number" name="month" value="{{ old('month', $salaryComponent->month) }}" min="1" max="12" class="form-input">
                </div>

                <div>
                    <label class="form-label">Year</label>
                    <input type="number" name="year" value="{{ old('year', $salaryComponent->year) }}" min="1900" max="2100" class="form-input">
                </div>

                <div>
                    <label class="form-label">Effective From</label>
                    <input type="date" name="effective_from" value="{{ old('effective_from', $salaryComponent->effective_from?->format('Y-m-d')) }}" class="form-input">
                </div>

                <div>
                    <label class="form-label">Effective To</label>
                    <input type="date" name="effective_to" value="{{ old('effective_to', $salaryComponent->effective_to?->format('Y-m-d')) }}" class="form-input">
                </div>

                <div class="sm:col-span-2">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" rows="2" class="form-input">{{ old('notes', $salaryComponent->notes) }}</textarea>
                </div>
            </div>
        </form>
    </div>

    <div class="flex justify-end">
        <button type="submit" form="component-form" class="btn-primary">Update</button>
    </div>
</div>
@endsection
