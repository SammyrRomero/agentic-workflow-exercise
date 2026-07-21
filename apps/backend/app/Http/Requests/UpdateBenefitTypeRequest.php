<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBenefitTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        $benefitTypeId = $this->route('benefit_type')?->id;

        return [
            'name' => ['sometimes', 'required', 'string', 'max:100', "unique:benefit_types,name,{$benefitTypeId}"],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
