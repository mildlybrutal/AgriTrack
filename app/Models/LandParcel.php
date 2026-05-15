<?php

namespace App\Models;

use Database\Factories\LandParcelFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class LandParcel extends Model
{
    /** @use HasFactory<LandParcelFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'farmer_id',
        'survey_number',
        'subdivision',
        'village',
        'taluka',
        'district',
        'state',
        'area_acres',
        'land_type',
        'ownership_type',
        'soil_type',
        'water_source',
        'crop_season',
        'current_crop',
        'remarks',
        'created_by',
    ];

    /**
     * @return BelongsTo<Farmer, $this>
     */
    public function farmer(): BelongsTo
    {
        return $this->belongsTo(Farmer::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @return HasMany<SchemeApplication, $this>
     */
    public function schemeApplications(): HasMany
    {
        return $this->hasMany(SchemeApplication::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'area_acres' => 'decimal:3',
        ];
    }
}
