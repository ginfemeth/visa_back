<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


class VisaDossier extends Model
{
    protected $fillable = [
        'applicant_name',
        'passport_number',
        'country',
        'status',
    ];

    public function files(): HasMany
    {
        return $this->hasMany(VisaFile::class);
    }
}
