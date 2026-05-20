<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Relations\HasMany;
use MongoDB\Laravel\Relations\BelongsToMany;

class Agency extends Model
{
    protected $fillable = [
        'name',
        'type',
        'registration_no',
        'status',
        'lat',
        'lng',
        'phone',
        'address',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function resources(): \MongoDB\Laravel\Relations\EmbedsMany
    {
        return $this->embedsMany(Resource::class);
    }

    public function alerts()
    {
        return Alert::where('agency_assignments.agency_id', $this->id);
    }

    public function getAlertsAttribute()
    {
        return $this->alerts()->get();
    }

    /** Messages received by this agency */
    public function receivedMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'receiver_agency_id');
    }
}
