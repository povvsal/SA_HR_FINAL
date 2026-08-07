<?php

namespace App\Http\Requests;

use App\Enums\Roles;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->canManageEmployees();
    }

    public function rules(): array
    {
        $employeeId = $this->route('employee')->id;

        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$employeeId.',id',
            'password' => 'nullable|string|min:8|confirmed',
            'role' => ['required', Rule::enum(Roles::class)],
            'employee_id' => 'required|string|max:50|unique:users,employee_id,'.$employeeId.',id',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'department_id' => 'nullable|exists:departments,id',
            'position_id' => 'nullable|exists:positions,id',
            'hire_date' => 'required|date',
            'employment_status' => 'required|in:active,inactive,terminated',
            'base_salary' => 'nullable|numeric|min:0',
            'photo' => 'nullable|image|max:2048',
        ];
    }
}
