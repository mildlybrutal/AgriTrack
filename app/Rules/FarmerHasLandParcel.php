<?php

namespace App\Rules;

use App\Models\Farmer;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class FarmerHasLandParcel implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $hasLandParcel = Farmer::query()
            ->whereKey($value)
            ->whereHas('landParcels')
            ->exists();

        if (! $hasLandParcel) {
            $fail('The selected farmer must have at least one land parcel.');
        }
    }
}
