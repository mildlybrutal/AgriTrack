<?php

namespace App\Models;

use Database\Factories\SchemeApplicationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SchemeApplication extends Model
{
    /** @use HasFactory<SchemeApplicationFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'application_number',
        'farmer_id',
        'scheme_id',
        'land_parcel_id',
        'applied_date',
        'status',
        'status_remarks',
        'benefit_disbursed_amount',
        'disbursed_date',
        'processed_by',
        'created_by',
    ];

    protected $attributes = [
        'status' => 'pending',
    ];

    protected static function booted(): void
    {
        static::creating(function (SchemeApplication $application): void {
            if ($application->application_number !== null) {
                return;
            }

            $year = now()->format('Y');
            $count = static::withTrashed()->whereYear('created_at', $year)->count() + 1;

            $application->application_number = sprintf('APP-%s-%04d', $year, $count);
        });
    }

    /**
     * @return BelongsTo<Farmer, $this>
     */
    public function farmer(): BelongsTo
    {
        return $this->belongsTo(Farmer::class);
    }

    /**
     * @return BelongsTo<Scheme, $this>
     */
    public function scheme(): BelongsTo
    {
        return $this->belongsTo(Scheme::class);
    }

    /**
     * @return BelongsTo<LandParcel, $this>
     */
    public function landParcel(): BelongsTo
    {
        return $this->belongsTo(LandParcel::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @return HasMany<SchemeDocument, $this>
     */
    public function documents(): HasMany
    {
        return $this->hasMany(SchemeDocument::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'applied_date' => 'date',
            'benefit_disbursed_amount' => 'decimal:2',
            'disbursed_date' => 'date',
        ];
    }
}
