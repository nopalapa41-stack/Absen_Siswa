<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSchoolClassRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'class_code' => ['required', 'string', 'max:50', 'unique:school_classes,class_code'],
            'department_id' => ['required', 'exists:departments,id'],
            'grade_level' => ['required', 'integer', 'in:10,11,12'],
            'homeroom_teacher_id' => ['nullable', 'exists:users,id'],
        ];
    }
}
