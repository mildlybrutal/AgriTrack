<?php

namespace App\Models;

use Database\Factories\FarmerFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Farmer extends Model
{
    /** @use HasFactory<FarmerFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'farmer_code',
        'full_name',
        'father_name',
        'date_of_birth',
        'gender',
        'category',
        'mobile',
        'aadhaar_number',
        'email',
        'photo',
        'address_village',
        'address_taluka',
        'address_district',
        'address_state',
        'address_pincode',
        'bank_account_number',
        'bank_ifsc',
        'bank_name',
        'is_active',
        'created_by',
    ];

    protected $attributes = [
        'is_active' => true,
    ];

    protected static function booted(): void
    {
        static::creating(function (Farmer $farmer): void {
            if ($farmer->farmer_code !== null) {
                return;
            }

            $year = now()->format('Y');
            $count = static::withTrashed()->whereYear('created_at', $year)->count() + 1;

            $farmer->farmer_code = sprintf('FMR-%s-%04d', $year, $count);
        });
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @return HasMany<LandParcel, $this>
     */
    public function landParcels(): HasMany
    {
        return $this->hasMany(LandParcel::class);
    }

    /**
     * @return HasMany<SchemeApplication, $this>
     */
    public function schemeApplications(): HasMany
    {
        return $this->hasMany(SchemeApplication::class);
    }

    /**
     * @param  Builder<Farmer>  $query
     * @return Builder<Farmer>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @param  Builder<Farmer>  $query
     * @return Builder<Farmer>
     */
    public function scopeByDistrict(Builder $query, string $district): Builder
    {
        return $query->where('address_district', $district);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'is_active' => 'boolean',
        ];
    }
}
