<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RestoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'backup_file' => ['required', 'file', 'max:102400'],
        ];
    }

    public function messages(): array
    {
        return [
            'backup_file.required' => 'Please select a backup file to restore.',
            'backup_file.mimetypes' => 'Invalid backup file format. Please select a valid backup file.',
            'backup_file.max' => 'Backup file size must not exceed 100MB.',
        ];
    }
}
