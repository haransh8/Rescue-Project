<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Resource extends Model
{
    protected $fillable = [
        'type',
        'name',
        'quantity',
        'status',
    ];

    protected $casts = [
        'quantity' => 'integer',
    ];

    /**
     * Parent Agency relationship.
     */
    public function agency()
    {
        return $this->parent();
    }

    /**
     * Helper to get agency_id for compatibility.
     */
    public function getAgencyIdAttribute()
    {
        $parent = $this->parent();
        return $parent ? $parent->id : null;
    }
}
