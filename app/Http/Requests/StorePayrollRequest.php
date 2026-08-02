<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePayrollRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->canManageEmployees();
    }

    public function rules(): array
    {
        return [
            'employee_id' => 'required|exists:users,id',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:1900|max:2100',
            'base_salary' => 'required|numeric|min:0',
            'total_allowance' => 'nullable|numeric|min:0',
            'total_overtime' => 'nullable|numeric|min:0',
            'total_bonus' => 'nullable|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'total_deduction' => 'nullable|numeric|min:0',
            'net_salary' => 'required|numeric|min:0',
            'status' => 'required|in:draft,processed,paid',
            'payment_date' => 'nullable|date',
        ];
    }
}
