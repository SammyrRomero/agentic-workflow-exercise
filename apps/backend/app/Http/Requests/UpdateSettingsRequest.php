<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'association_name' => ['sometimes', 'required', 'string', 'max:255'],
            'association_address' => ['sometimes', 'required', 'string', 'max:500'],
            'contact_number' => ['sometimes', 'required', 'string', 'max:50'],
            'email_address' => ['sometimes', 'nullable', 'email', 'max:255'],
            'default_membership_fee' => ['sometimes', 'required', 'numeric', 'min:0'],
            'currency_symbol' => ['sometimes', 'required', 'string', 'max:10'],
        ];
    }

    public function messages(): array
    {
        return [
            'association_name.required' => 'The association name field is required.',
            'association_address.required' => 'The association address field is required.',
            'contact_number.required' => 'The contact number field is required.',
            'default_membership_fee.required' => 'The default membership fee field is required.',
            'default_membership_fee.numeric' => 'The default membership fee must be a number.',
            'email_address.email' => 'Please enter a valid email address.',
        ];
    }
}
