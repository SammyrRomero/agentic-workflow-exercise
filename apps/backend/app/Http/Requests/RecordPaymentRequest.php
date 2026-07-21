<?php

namespace App\Http\Requests;

use App\Models\Payment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class RecordPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'payment_month' => ['required', 'integer', 'between:1,12'],
            'payment_year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'receipt_number' => ['required', 'string', 'max:100'],
            'amount' => ['required', 'numeric', 'min:0.01'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            $memberParam = $this->route('member');
            $memberId = is_object($memberParam) ? $memberParam->getKey() : (int) $memberParam;
            $month = $this->input('payment_month');
            $year = $this->input('payment_year');

            if ($memberId && $month && $year) {
                $exists = Payment::where('member_id', $memberId)
                    ->where('payment_month', $month)
                    ->where('payment_year', $year)
                    ->exists();

                if ($exists) {
                    $validator->errors()->add(
                        'payment_month',
                        'A payment for this member for this month and year already exists.'
                    );
                }
            }
        });
    }
}
