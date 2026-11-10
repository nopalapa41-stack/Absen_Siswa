<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckInRequest extends FormRequest
{
    // Public kiosk form — no authenticated user required
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'student_id' => ['required', 'exists:students,id'],
            'passcode' => ['required', 'digits:4'],
        ];
    }

    public function messages(): array
    {
        return [
            'student_id.required' => 'Silakan pilih nama Anda dari daftar.',
            'student_id.exists' => 'Data siswa tidak ditemukan.',
            'passcode.digits' => 'Passcode harus terdiri dari 4 digit angka.',
        ];
    }
}
