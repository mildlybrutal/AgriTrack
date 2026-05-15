<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFarmerRequest extends FormRequest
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
        $farmerId = $this->route('farmer')?->id ?? $this->route('farmer');

        return [
            'full_name' => ['required', 'string', 'max:255'],
            'father_name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'gender' => ['required', Rule::in(['male', 'female', 'other'])],
            'category' => ['required', Rule::in(['general', 'obc', 'sc', 'st'])],
            'mobile' => ['required', 'digits:10'],
            'aadhaar_number' => ['nullable', 'digits:12', Rule::unique('farmers', 'aadhaar_number')->ignore($farmerId)],
            'email' => ['nullable', 'email', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'address_village' => ['required', 'string', 'max:255'],
            'address_taluka' => ['required', 'string', 'max:255'],
            'address_district' => ['required', 'string', 'max:255'],
            'address_state' => ['required', 'string', 'max:255'],
            'address_pincode' => ['required', 'digits:6'],
            'bank_account_number' => ['nullable', 'string', 'max:32'],
            'bank_ifsc' => ['nullable', 'string', 'max:16'],
            'bank_name' => ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
