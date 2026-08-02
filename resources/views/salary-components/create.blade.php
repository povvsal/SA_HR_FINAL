@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">Add Salary Component</h1>
        <a href="{{ route('salary-components.index') }}" class="text-gray-600 hover:text-gray-900">Back</a>
    </div>

    <form method="POST" action="{{ route('salary-components.store') }}" class="bg-white rounded-lg shadow border border-gray-200 p-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Type *</label>
                <select name="type" required
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 @error('type') border-red-500 @enderror">
                    <option value="allowance" {{ old('type') == 'allowance' ? 'selected' : '' }}>Allowance</option>
                    <option value="deduction" {{ old('type') == 'deduction' ? 'selected' : '' }}>Deduction</option>
                    <option value="bonus" {{ old('type') == 'bonus' ? 'selected' : '' }}>Bonus</option>
                    <option value="overtime" {{ old('type') == 'overtime' ? 'selected' : '' }}>Overtime</option>
                </select>
                @error('type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Employee *</label>
                <select name="employee_id" required
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select Employee</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ old('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Amount *</label>
                <input type="number" name="amount" value="{{ old('amount', 0) }}" step="0.01" required
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="is_taxable" value="1" {{ old('is_taxable') ? 'checked' : '' }}
                    id="is_taxable" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                <label for="is_taxable" class="ml-2 block text-sm text-gray-700">Is Taxable</label>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Month (optional)</label>
                <input type="number" name="month" value="{{ old('month') }}" min="1" max="12"
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Year (optional)</label>
                <input type="number" name="year" value="{{ old('year') }}" min="1900" max="2100"
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Effective From</label>
                <input type="date" name="effective_from" value="{{ old('effective_from') }}"
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Effective To</label>
                <input type="date" name="effective_to" value="{{ old('effective_to') }}"
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                <textarea name="notes" rows="2"
                    class="block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">{{ old('notes') }}</textarea>
            </div>
        </div>

        <div class="flex justify-end mt-6">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
                Save
            </button>
        </div>
    </form>
</div>
@endsection
