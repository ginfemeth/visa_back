<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisaFile extends Model
{
    protected $fillable = [
        'visa_dossier_id',
        'original_name',
        'path',
        'mime_type',
        'size',
    ];

    public function dossier(): BelongsTo
    {
        return $this->belongsTo(VisaDossier::class, 'visa_dossier_id');
    }
}
