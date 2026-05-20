<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Relations\BelongsTo;
use MongoDB\Laravel\Relations\BelongsToMany;

class Alert extends Model
{
    protected $fillable = [
        'title',
        'description',
        'severity',
        'lat',
        'lng',
        'issued_by',
        'is_active',
        'source',
        'agency_assignments',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'lat'       => 'float',
        'lng'       => 'float',
    ];

    /** The admin who issued this alert */
    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    /** Agencies that received this alert */
    public function agencies()
    {
        $agencyIds = collect($this->agency_assignments ?? [])->pluck('agency_id')->all();
        return Agency::whereIn('_id', $agencyIds);
    }

    public function getAgenciesAttribute()
    {
        return $this->agencies()->get();
    }
}
