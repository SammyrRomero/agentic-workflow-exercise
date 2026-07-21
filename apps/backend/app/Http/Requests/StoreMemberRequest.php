<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, string|\Closure>> */
    public function rules(): array
    {
        return [
            'psca_number' => ['required', 'string', 'max:50', 'unique:members,psca_number'],
            'osca_number' => ['nullable', 'string', 'max:50', 'unique:members,osca_number'],
            'philsys_number' => ['nullable', 'string', 'max:50'],
            'rrn' => ['nullable', 'string', 'max:50'],
            'osca_date_issued' => ['nullable', 'date', function ($attribute, $value, $fail) {
                if ($value && ! $this->input('osca_number')) {
                    $fail('OSCA Date Issued can only be entered if an OSCA Number exists.');
                }
            }, 'after_or_equal:1900-01-01', 'before_or_equal:today'],
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'birthdate' => ['required', 'date', 'before:today', 'after:150 years ago'],
            'gender' => ['required', 'string', 'max:20', 'in:Male,Female'],
            'civil_status' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'contact_number' => ['nullable', 'string', 'max:30'],
            'date_registered' => ['nullable', 'date'],
            'status' => ['nullable', 'string', 'in:active,inactive,suspended,deceased'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if (! $this->has('status')) {
            $this->merge(['status' => 'active']);
        }
    }
}
