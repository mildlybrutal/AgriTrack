<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSchemeRequest extends FormRequest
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
        $schemeId = $this->route('scheme')?->id ?? $this->route('scheme');

        return [
            'scheme_code' => ['required', 'string', 'max:50', Rule::unique('schemes', 'scheme_code')->ignore($schemeId)],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'department' => ['required', 'string', 'max:255'],
            'eligibility_criteria' => ['required', 'string'],
            'benefit_amount' => ['nullable', 'numeric', 'min:0'],
            'benefit_type' => ['required', Rule::in(['cash', 'subsidy', 'insurance', 'equipment', 'training', 'other'])],
            'application_start_date' => ['nullable', 'date'],
            'application_end_date' => ['nullable', 'date', 'after_or_equal:application_start_date'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
