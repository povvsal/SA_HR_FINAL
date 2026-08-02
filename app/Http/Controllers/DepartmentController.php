<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\UpdateDepartmentRequest;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Department::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $departments = $query->withCount('employees')
            ->orderBy('name')
            ->paginate(15);

        return view('departments.index', compact('departments'));
    }

    public function create(): View
    {
        $managers = User::whereIn('role', ['admin', 'hr'])
            ->orWhereNull('role')
            ->get();

        return view('departments.create', compact('managers'));
    }

    public function store(StoreDepartmentRequest $request): RedirectResponse
    {
        Department::create($request->validated());

        return redirect()->route('departments.index')
            ->with('success', 'Department created successfully.');
    }

    public function show(Department $department): View
    {
        $department->load(['manager', 'employees', 'positions']);

        $employees = $department->employees()
            ->with('position')
            ->orderBy('name')
            ->get();

        return view('departments.show', compact('department', 'employees'));
    }

    public function edit(Department $department): View
    {
        $managers = User::whereIn('role', ['admin', 'hr'])->get();

        return view('departments.edit', compact('department', 'managers'));
    }

    public function update(UpdateDepartmentRequest $request, Department $department): RedirectResponse
    {
        $department->update($request->validated());

        return redirect()->route('departments.index')
            ->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        $department->delete();

        return redirect()->route('departments.index')
            ->with('success', 'Department deleted successfully.');
    }

    public function transfer(Request $request): RedirectResponse
    {
        $request->validate([
            'employee_id' => 'required|exists:users,id',
            'department_id' => 'required|exists:departments,id',
        ]);

        $employee = User::findOrFail($request->input('employee_id'));
        $employee->update([
            'department_id' => $request->input('department_id'),
        ]);

        return redirect()->back()->with('success', 'Employee transferred successfully.');
    }
}
