<?php

namespace App\Http\Controllers;

use App\Enums\Roles;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Department;
use App\Models\Position;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::employees()->with(['department', 'position']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('employee_id', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('department')) {
            $query->where('department_id', $request->input('department'));
        }

        if ($request->filled('status')) {
            $query->where('employment_status', $request->input('status'));
        }

        $employees = $query->orderBy('created_at', 'desc')->paginate(15);

        $departments = Department::all();

        return view('employees.index', compact('employees', 'departments'));
    }

    public function create(): View
    {
        $departments = Department::all();
        $positions = Position::all();
        $roles = Roles::cases();

        return view('employees.create', compact('departments', 'positions', 'roles'));
    }

    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('employees', 'public');
        }

        User::create($data);

        return redirect()->route('employees.index')
            ->with('success', 'Employee added successfully.');
    }

    public function show(User $employee): View
    {
        $employee->load(['department', 'position', 'leaveRequests', 'leaveBalances', 'payrolls']);

        $currentLeaveBalance = $employee->leaveBalances()
            ->with('leaveType')
            ->where('year', now()->year)
            ->get();

        $recentAttendance = $employee->attendances()
            ->orderBy('date', 'desc')
            ->limit(10)
            ->get();

        return view('employees.show', compact('employee', 'currentLeaveBalance', 'recentAttendance'));
    }

    public function edit(User $employee): View
    {
        $departments = Department::all();
        $positions = Position::all();
        $roles = Roles::cases();

        return view('employees.edit', compact('employee', 'departments', 'positions', 'roles'));
    }

    public function update(UpdateEmployeeRequest $request, User $employee): RedirectResponse
    {
        $data = $request->validated();

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('employees', 'public');

            if ($employee->photo) {
                \Storage::disk('public')->delete($employee->photo);
            }
        }

        $employee->update($data);

        return redirect()->route('employees.index')
            ->with('success', 'Employee updated successfully.');
    }

    public function destroy(User $employee): RedirectResponse
    {
        if ($employee->photo) {
            \Storage::disk('public')->delete($employee->photo);
        }

        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }

    public function resetPassword(Request $request, User $employee): RedirectResponse
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $employee->update([
            'password' => Hash::make($request->input('password')),
        ]);

        return redirect()->back()->with('success', 'Password reset successfully.');
    }
}
