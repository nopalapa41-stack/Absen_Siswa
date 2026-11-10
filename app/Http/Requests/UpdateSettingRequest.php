<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'school_name' => ['required', 'string', 'max:255'],
            'school_start_time' => ['required', 'date_format:H:i'],
            'late_cutoff_minutes' => ['required', 'integer', 'min:0', 'max:120'],
            'passcode_expiration_seconds' => ['required', 'integer', 'min:10', 'max:1800'],
        ];
    }
}
