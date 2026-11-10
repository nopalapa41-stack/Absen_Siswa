<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:10', 'unique:departments,code'],
            'name' => ['required', 'string', 'max:255'],
            'department_head_id' => ['nullable', 'exists:users,id'],
        ];
    }
}
