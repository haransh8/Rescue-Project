<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Alert;
use Illuminate\Support\Facades\Auth;

class AlertInbox extends Component
{
    public function acknowledge($alertId)
    {
        $agency = Auth::user()->agency;
        if (!$agency) return;

        $alert = Alert::find($alertId);
        if (!$alert) return;

        // Mark acknowledged
        $acknowledgements = $alert->acknowledgements ?? [];
        $acknowledgements[$agency->id] = now()->toISOString();
        $alert->acknowledgements = $acknowledgements;
        $alert->save();

        // Decrement one available resource quantity
        $resource = $agency->resources()
            ->where('status', 'available')
            ->where('quantity', '>', 0)
            ->first();

        if ($resource) {
            $resource->quantity = max(0, $resource->quantity - 1);
            if ($resource->quantity === 0) {
                $resource->status = 'deployed';
            }
            $resource->save();
        }
    }

    public function render()
    {
        $agency = Auth::user()->agency;
        $alerts = collect();

        if ($agency) {
            $alerts = $agency->alerts()
                ->where('is_active', true)
                ->orderBy('created_at', 'desc')
                ->get()
                ->filter(fn($alert) => !isset(($alert->acknowledgements ?? [])[$agency->id]));
        }

        return view('livewire.alert-inbox', ['alerts' => $alerts]);
    }
}
