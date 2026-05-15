<?php

namespace App\Models;

use Database\Factories\SchemeFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Scheme extends Model
{
    /** @use HasFactory<SchemeFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'scheme_code',
        'name',
        'description',
        'department',
        'eligibility_criteria',
        'benefit_amount',
        'benefit_type',
        'application_start_date',
        'application_end_date',
        'is_active',
        'created_by',
    ];

    protected $attributes = [
        'is_active' => true,
    ];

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
     * @param  Builder<Scheme>  $query
     * @return Builder<Scheme>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @param  Builder<Scheme>  $query
     * @return Builder<Scheme>
     */
    public function scopeByDistrict(Builder $query, string $district): Builder
    {
        return $query->whereHas('schemeApplications.farmer', function (Builder $query) use ($district): void {
            $query->where('address_district', $district);
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'benefit_amount' => 'decimal:2',
            'application_start_date' => 'date',
            'application_end_date' => 'date',
            'is_active' => 'boolean',
        ];
    }
}
