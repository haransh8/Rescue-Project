<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Agency;
use App\Models\Alert;
use App\Models\Resource;
use App\Livewire\AlertInbox;
use Livewire\Livewire;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class IncidentWorkflowTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Force the connection to mongodb for the models to work correctly under testing
        config(['database.default' => 'mongodb']);
        config(['database.connections.mongodb.database' => 'rescue_platform']);
    }

    public function test_entire_10_step_incident_response_workflow()
    {
        // 1. Setup Agency, User, and Inventory Resource
        $agency = Agency::create([
            'name'            => 'Test Medical Service',
            'type'            => 'medical',
            'registration_no' => 'REG-' . uniqid(),
            'status'          => 'approved',
        ]);

        $user = User::create([
            'name'      => 'Test Responder',
            'email'     => 'responder-' . uniqid() . '@test.com',
            'password'  => bcrypt('password'),
            'agency_id' => $agency->id,
        ]);

        $resource = new Resource([
            'name'      => 'Advanced Ambulance',
            'type'      => 'vehicle',
            'quantity'  => 5,
            'status'    => 'available',
        ]);
        $agency->resources()->save($resource);

        // 2. Setup Incident Alert and associate with Agency
        $alert = Alert::create([
            'title'       => 'Critical Accident on Hwy 1',
            'description' => 'Two cars involved, multiple injuries.',
            'severity'    => 'critical',
            'lat'         => 12.9716,
            'lng'         => 77.5946,
            'is_active'   => true,
            'source'      => 'public',
        ]);

        $alert->agency_assignments = [
            [
                'agency_id'          => $agency->id,
                'is_acknowledged'    => false,
                'acknowledged_at'    => null,
                'step'               => 1,
                'assigned_resources' => [],
                'created_at'         => now()->toDateTimeString(),
                'updated_at'         => now()->toDateTimeString(),
            ]
        ];
        $alert->save();

        // Authenticate User
        Auth::login($user);

        // 3. Run Livewire Step-by-Step Test Sequence
        Livewire::test(AlertInbox::class)
            // Step 2: Accept Incident
            ->call('acceptIncident', $alert->id)
            ->assertHasNoErrors()
            
            // Step 3: Open Resource Assignment
            ->call('openResourceAssignment', $alert->id)
            ->assertHasNoErrors()

            // Step 4: Check Inventory
            ->call('checkInventory', $alert->id)
            ->assertHasNoErrors()

            // Proceed to Step 5 (Allocation Card)
            ->call('proceedToAllocation', $alert->id)
            ->assertHasNoErrors()

            // Step 5: Assign Resources (select 2 ambulances)
            ->set('selectedResources', [
                $alert->id => [
                    $resource->id => 2
                ]
            ])
            ->call('assignResources', $alert->id)
            ->assertHasNoErrors();

        // Verify Step 5 database status (assigned resources recorded)
        $alert->refresh();
        $assignments = $alert->agency_assignments ?? [];
        $this->assertCount(1, $assignments);
        $assignment = (array)$assignments[0];
        
        $this->assertEquals(6, $assignment['step']);
        $assignedResources = (array)$assignment['assigned_resources'];
        $this->assertCount(1, $assignedResources);
        $firstAssigned = (array)$assignedResources[0];
        $this->assertEquals(2, $firstAssigned['quantity']);

        // Step 6: Deduct Inventory
        Livewire::test(AlertInbox::class)
            ->call('deductInventory', $alert->id)
            ->assertHasNoErrors();

        // Verify Step 6 database status (inventory quantity decremented)
        // Note: resources are embedded, so we load them from parent agency relation
        $agency->refresh();
        $updatedResource = $agency->resources()->find($resource->id);
        $this->assertEquals(3, $updatedResource->quantity); // 5 - 2 = 3

        // Step 7: Dispatch Teams
        Livewire::test(AlertInbox::class)
            ->call('dispatchTeams', $alert->id)
            ->assertHasNoErrors();

        // Step 8: Resolve Incident
        Livewire::test(AlertInbox::class)
            ->call('resolveIncident', $alert->id)
            ->assertHasNoErrors();

        // Step 9: Return Resources
        Livewire::test(AlertInbox::class)
            ->call('returnResources', $alert->id)
            ->assertHasNoErrors();

        // Step 10: Restore Inventory
        Livewire::test(AlertInbox::class)
            ->call('restoreInventory', $alert->id)
            ->assertHasNoErrors();

        // Verify Step 10 database status (inventory fully restored)
        $agency->refresh();
        $finalResource = $agency->resources()->find($resource->id);
        $this->assertEquals(5, $finalResource->quantity); // 3 + 2 = 5
        
        $alert->refresh();
        $assignments = $alert->agency_assignments ?? [];
        $this->assertCount(1, $assignments);
        $assignment = (array)$assignments[0];
        $this->assertEquals(11, $assignment['step']);

        // Cleanup
        $alert->delete();
        $user->delete();
        $agency->delete();
    }
}
