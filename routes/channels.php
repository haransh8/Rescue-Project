<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('agency.{agencyId}.chat', function ($user, $agencyId) {
    if ($agencyId === 'admin') {
        return $user->hasRole('super_admin');
    }
    return (string) $user->agency_id === (string) $agencyId
        && $user->agency?->status === 'approved';
});

