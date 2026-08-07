<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->canManageEmployees();
    }

    public function rules(): array
    {
        $id = $this->route('department')->id;

        return [
            'name' => 'required|string|max:255|unique:departments,name,'.$id.',id',
            'description' => 'nullable|string',
            'manager_id' => 'nullable|exists:users,id',
            'budget' => 'nullable|numeric|min:0',
        ];
    }
}
