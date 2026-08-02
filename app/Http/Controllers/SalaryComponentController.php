<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSalaryComponentRequest;
use App\Models\SalaryComponent;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SalaryComponentController extends Controller
{
    public function index(Request $request): View
    {
        $query = SalaryComponent::with('employee');

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->input('employee_id'));
        }

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        if ($request->filled('month')) {
            $query->where('month', $request->input('month'));
        }

        if ($request->filled('year')) {
            $query->where('year', $request->input('year'));
        }

        $components = $query->orderBy('created_at', 'desc')->paginate(15);
        $employees = User::employees()->get();

        return view('salary-components.index', compact('components', 'employees'));
    }

    public function create(): View
    {
        $employees = User::employees()->get();

        return view('salary-components.create', compact('employees'));
    }

    public function store(StoreSalaryComponentRequest $request): RedirectResponse
    {
        $data = $request->validated();

        SalaryComponent::create($data);

        return redirect()->route('salary-components.index')
            ->with('success', 'Salary component added successfully.');
    }

    public function show(SalaryComponent $salaryComponent): View
    {
        $salaryComponent->load('employee');

        return view('salary-components.show', compact('salaryComponent'));
    }

    public function edit(SalaryComponent $salaryComponent): View
    {
        $employees = User::employees()->get();

        return view('salary-components.edit', compact('salaryComponent', 'employees'));
    }

    public function update(StoreSalaryComponentRequest $request, SalaryComponent $salaryComponent): RedirectResponse
    {
        $data = $request->validated();

        $salaryComponent->update($data);

        return redirect()->route('salary-components.index')
            ->with('success', 'Salary component updated successfully.');
    }

    public function destroy(SalaryComponent $salaryComponent): RedirectResponse
    {
        $salaryComponent->delete();

        return redirect()->route('salary-components.index')
            ->with('success', 'Salary component deleted successfully.');
    }
}
