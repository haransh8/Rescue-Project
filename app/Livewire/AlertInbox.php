<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Alert;
use App\Models\Resource;
use App\Events\ResourceStatusChanged;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class AlertInbox extends Component
{
    // Holds the selected resource quantities for assignment: [$alertId][$resourceId] => quantity
    public $selectedResources = [];
    
    // Error messages per alert ID
    public $errorMessages = [];

    // Milestone Names for Steps
    public $stepNames = [
        1 => 'Emergency Created',
        2 => 'Agency Accepts Incident',
        3 => 'Open Resource Assignment',
        4 => 'Check Inventory',
        5 => 'Assign Resources',
        6 => 'Deduct Inventory',
        7 => 'Dispatch Teams',
        8 => 'Resolve Incident',
        9 => 'Return Resources',
        10 => 'Restore Inventory',
    ];

    /**
     * Helper to update the assignment step and attributes on an Alert model.
     */
    private function updateAssignment($alertId, $agencyId, array $attributes)
    {
        $alert = Alert::find($alertId);
        if (!$alert) return null;

        $assignments = $alert->agency_assignments ?? [];
        $found = false;

        foreach ($assignments as &$assignment) {
            $assignment = (array)$assignment;
            if ($assignment['agency_id'] === $agencyId) {
                foreach ($attributes as $key => $val) {
                    $assignment[$key] = $val;
                }
                $assignment['updated_at'] = now()->toDateTimeString();
                $found = true;
                break;
            }
        }

        if (!$found) {
            $newAssignment = array_merge([
                'agency_id' => $agencyId,
                'is_acknowledged' => false,
                'acknowledged_at' => null,
                'step' => 1,
                'assigned_resources' => [],
                'created_at' => now()->toDateTimeString(),
                'updated_at' => now()->toDateTimeString(),
            ], $attributes);
            $assignments[] = $newAssignment;
        }

        $alert->agency_assignments = $assignments;
        $alert->save();

        return $alert;
    }

    /**
     * Helper to get a specific agency's assignment from an Alert.
     */
    private function getAssignment($alert, $agencyId)
    {
        if (!$alert) return null;
        $assignments = $alert->agency_assignments ?? [];
        foreach ($assignments as $assignment) {
            $assignment = (array)$assignment;
            if ($assignment['agency_id'] === $agencyId) {
                return $assignment;
            }
        }
        return null;
    }

    /**
     * Step 2: Agency Accepts Incident
     */
    public function acceptIncident($alertId)
    {
        $agency = Auth::user()->agency;
        if (!$agency) return;

        $this->updateAssignment($alertId, $agency->id, [
            'is_acknowledged' => true,
            'acknowledged_at' => now()->toDateTimeString(),
            'step'            => 2,
        ]);

        $this->dispatch('alert-step-updated');
    }

    /**
     * Step 3: Open Resource Assignment
     */
    public function openResourceAssignment($alertId)
    {
        $agency = Auth::user()->agency;
        if (!$agency) return;

        $this->updateAssignment($alertId, $agency->id, [
            'step' => 3,
        ]);

        $this->dispatch('alert-step-updated');
    }

    /**
     * Step 4: Check Inventory
     */
    public function checkInventory($alertId)
    {
        $agency = Auth::user()->agency;
        if (!$agency) return;

        // Check if there are any available resources in inventory
        $availableResourcesCount = $agency->resources
            ->where('status', 'available')
            ->where('quantity', '>', 0)
            ->count();

        if ($availableResourcesCount === 0) {
            $this->errorMessages[$alertId] = 'Inventory check failed: No available resources in inventory. Please add resources first.';
            return;
        }

        unset($this->errorMessages[$alertId]);

        $this->updateAssignment($alertId, $agency->id, [
            'step' => 4,
        ]);

        $this->dispatch('alert-step-updated');
    }

    /**
     * Step 4 -> 5: Proceed to Allocation UI
     */
    public function proceedToAllocation($alertId)
    {
        $agency = Auth::user()->agency;
        if (!$agency) return;

        $this->updateAssignment($alertId, $agency->id, [
            'step' => 5,
        ]);

        $this->dispatch('alert-step-updated');
    }

    /**
     * Step 5: Assign Resources
     */
    public function assignResources($alertId)
    {
        $agency = Auth::user()->agency;
        if (!$agency) return;

        // Extract requested resource allocations for this alert
        $allocations = $this->selectedResources[$alertId] ?? [];
        $assigned = [];
        
        $hasSelection = false;

        foreach ($allocations as $resourceId => $qty) {
            $qty = intval($qty);
            if ($qty <= 0) continue;

            $resource = $agency->resources()->find($resourceId);
            if (!$resource) {
                continue;
            }

            if ($resource->status !== 'available' || $resource->quantity < $qty) {
                $this->errorMessages[$alertId] = "Insufficient inventory for resource: {$resource->name} (Available: {$resource->quantity})";
                return;
            }

            $assigned[] = [
                'resource_id' => $resourceId,
                'name'        => $resource->name,
                'type'        => $resource->type,
                'quantity'    => $qty,
            ];
            $hasSelection = true;
        }

        if (!$hasSelection) {
            $this->errorMessages[$alertId] = 'Please select at least one resource to assign.';
            return;
        }

        unset($this->errorMessages[$alertId]);

        $this->updateAssignment($alertId, $agency->id, [
            'step'               => 6,
            'assigned_resources' => $assigned,
        ]);

        $this->dispatch('alert-step-updated');
    }

    /**
     * Step 6: Deduct Inventory
     */
    public function deductInventory($alertId)
    {
        $agency = Auth::user()->agency;
        if (!$agency) return;

        $alert = Alert::find($alertId);
        $assignment = $this->getAssignment($alert, $agency->id);

        if (empty($assignment) || !isset($assignment['assigned_resources'])) return;

        $assignedResources = $assignment['assigned_resources'];

        // Deduct quantities in the database
        foreach ($assignedResources as $assigned) {
            $assigned = (array)$assigned;
            $resource = $agency->resources()->find($assigned['resource_id']);
            if ($resource) {
                $resource->quantity = max(0, $resource->quantity - $assigned['quantity']);
                if ($resource->quantity === 0) {
                    $resource->status = 'deployed';
                }
                $resource->save();
            }
        }
        $agency->save();

        $this->updateAssignment($alertId, $agency->id, [
            'step' => 7,
        ]);

        $this->broadcastResourceUpdate($agency);
        $this->dispatch('alert-step-updated');
    }

    /**
     * Step 7: Dispatch Teams
     */
    public function dispatchTeams($alertId)
    {
        $agency = Auth::user()->agency;
        if (!$agency) return;

        $this->updateAssignment($alertId, $agency->id, [
            'step' => 8,
        ]);

        $this->dispatch('alert-step-updated');
    }

    /**
     * Step 8: Resolve Incident
     */
    public function resolveIncident($alertId)
    {
        $agency = Auth::user()->agency;
        if (!$agency) return;

        $this->updateAssignment($alertId, $agency->id, [
            'step' => 9,
        ]);

        $this->dispatch('alert-step-updated');
    }

    /**
     * Step 9: Return Resources
     */
    public function returnResources($alertId)
    {
        $agency = Auth::user()->agency;
        if (!$agency) return;

        $this->updateAssignment($alertId, $agency->id, [
            'step' => 10,
        ]);

        $this->dispatch('alert-step-updated');
    }

    /**
     * Step 10: Restore Inventory
     */
    public function restoreInventory($alertId)
    {
        $agency = Auth::user()->agency;
        if (!$agency) return;

        $alert = Alert::find($alertId);
        $assignment = $this->getAssignment($alert, $agency->id);

        if (empty($assignment) || !isset($assignment['assigned_resources'])) return;

        $assignedResources = $assignment['assigned_resources'];

        // Restore quantities and set status to available
        foreach ($assignedResources as $assigned) {
            $assigned = (array)$assigned;
            $resource = $agency->resources()->find($assigned['resource_id']);
            if ($resource) {
                $resource->quantity += $assigned['quantity'];
                $resource->status = 'available';
                $resource->save();
            }
        }
        $agency->save();

        // Complete/archive workflow for this alert by setting step = 11
        $this->updateAssignment($alertId, $agency->id, [
            'step'               => 11,
            'assigned_resources' => [], // clear assigned resources
        ]);

        $this->broadcastResourceUpdate($agency);
        $this->dispatch('alert-step-updated');
    }

    /**
     * Broadcast resource status changes to update live map markers.
     */
    protected function broadcastResourceUpdate($agency)
    {
        $allResources = $agency->resources;

        try {
            broadcast(new ResourceStatusChanged(
                $agency->id,
                $allResources->map(fn($r) => [
                    'name'     => $r->name,
                    'quantity' => $r->quantity,
                    'status'   => $r->status,
                ])->values()->toArray(),
                $agency->name,
                $agency->type
            ));
        } catch (\Exception $e) {
            Log::error('Broadcast error during inventory update: ' . $e->getMessage());
        }
    }

    public function render()
    {
        $agency = Auth::user()->agency;
        $alerts = collect();

        if ($agency) {
            // Load all active alerts assigned to this agency
            $alerts = $agency->alerts()
                ->where('is_active', true)
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('livewire.alert-inbox', ['alerts' => $alerts]);
    }
}

