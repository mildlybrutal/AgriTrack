<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSchemeApplicationStatusRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(['pending', 'under_review', 'approved', 'rejected', 'disbursed'])],
            'status_remarks' => ['nullable', 'string'],
            'benefit_disbursed_amount' => ['nullable', 'numeric', 'min:0'],
            'disbursed_date' => ['nullable', 'date'],
        ];
    }
}
