<?php

namespace App\Http\Requests;

use App\Rules\FarmerHasLandParcel;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSchemeApplicationRequest extends FormRequest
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
            'farmer_id' => ['required', 'exists:farmers,id', new FarmerHasLandParcel],
            'scheme_id' => ['required', 'exists:schemes,id'],
            'land_parcel_id' => ['nullable', 'exists:land_parcels,id'],
            'applied_date' => ['required', 'date'],
            'status' => ['sometimes', Rule::in(['pending', 'under_review', 'approved', 'rejected', 'disbursed'])],
            'status_remarks' => ['nullable', 'string'],
            'benefit_disbursed_amount' => ['nullable', 'numeric', 'min:0'],
            'disbursed_date' => ['nullable', 'date'],
        ];
    }
}
