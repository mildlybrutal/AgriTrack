<?php

namespace App\Models;

use Database\Factories\SchemeDocumentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SchemeDocument extends Model
{
    /** @use HasFactory<SchemeDocumentFactory> */
    use HasFactory;

    protected $fillable = [
        'scheme_application_id',
        'document_type',
        'file_path',
        'uploaded_by',
    ];

    /**
     * @return BelongsTo<SchemeApplication, $this>
     */
    public function schemeApplication(): BelongsTo
    {
        return $this->belongsTo(SchemeApplication::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
