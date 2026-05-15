<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLandParcelRequest extends FormRequest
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
            'survey_number' => ['required', 'string', 'max:255'],
            'subdivision' => ['nullable', 'string', 'max:255'],
            'village' => ['required', 'string', 'max:255'],
            'taluka' => ['required', 'string', 'max:255'],
            'district' => ['required', 'string', 'max:255'],
            'state' => ['required', 'string', 'max:255'],
            'area_acres' => ['required', 'numeric', 'min:0.001'],
            'land_type' => ['required', Rule::in(['irrigated', 'unirrigated', 'forest', 'wasteland'])],
            'ownership_type' => ['required', Rule::in(['owned', 'leased', 'shared'])],
            'soil_type' => ['nullable', 'string', 'max:255'],
            'water_source' => ['nullable', Rule::in(['canal', 'well', 'borewell', 'rain_fed', 'other'])],
            'crop_season' => ['nullable', Rule::in(['kharif', 'rabi', 'zaid', 'perennial'])],
            'current_crop' => ['nullable', 'string', 'max:255'],
            'remarks' => ['nullable', 'string'],
        ];
    }
}
