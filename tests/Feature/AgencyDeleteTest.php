<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Agency;
use App\Models\Resource;
use App\Models\Message;
use App\Models\Alert;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AgencyDeleteTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'mongodb']);
        config(['database.connections.mongodb.database' => 'rescue_platform']);

        if (!Role::where('name', 'super_admin')->exists()) {
            Role::create(['name' => 'super_admin']);
        }
    }

    public function test_admin_can_completely_delete_agency_with_related_data()
    {
        // 1. Setup Agency
        $agency = Agency::create([
            'name'            => 'Sector 8 Fire Brigade',
            'type'            => 'fire',
            'registration_no' => 'REG-' . uniqid(),
            'status'          => 'approved',
        ]);

        // 2. Setup Agency User
        $user = User::create([
            'name'      => 'Captain Smoke',
            'email'     => 'smoke-' . uniqid() . '@test.com',
            'password'  => bcrypt('password'),
            'agency_id' => $agency->id,
        ]);

        // 3. Setup Resource
        $resource = new Resource([
            'name'      => 'Water Tender',
            'type'      => 'vehicle',
            'quantity'  => 3,
            'status'    => 'available',
        ]);
        $agency->resources()->save($resource);

        // 4. Setup Messages (received by agency, sent by user)
        $msgSent = Message::create([
            'sender_id'          => $user->id,
            'receiver_agency_id' => null,
            'body'               => 'Departing Sector 8 depot.',
        ]);

        $msgReceived = Message::create([
            'sender_id'          => 'admin_id_here',
            'receiver_agency_id' => $agency->id,
            'body'               => 'Affirmative. Use caution.',
        ]);

        // 5. Associate Agency with Alert (pivot table check)
        $alert = Alert::create([
            'title'       => 'Warehouse Blazing',
            'description' => 'Industrial warehouse fire.',
            'severity'    => 'critical',
            'is_active'   => true,
            'source'      => 'system',
        ]);

        $alert->agency_assignments = [
            [
                'agency_id'          => $agency->id,
                'is_acknowledged'    => false,
                'acknowledged_at'    => null,
                'step'               => 3,
                'assigned_resources' => [],
                'created_at'         => now()->toDateTimeString(),
                'updated_at'         => now()->toDateTimeString(),
            ]
        ];
        $alert->save();

        // 6. Setup Admin and Login
        $admin = User::create([
            'name'     => 'Platform Administrator',
            'email'    => 'admin-' . uniqid() . '@test.com',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole('super_admin');

        $this->actingAs($admin);

        // 7. Fire DELETE request
        $response = $this->delete(route('admin.management.agencies.destroy', $agency));

        // 8. Assert Redirect and Status Flash
        $response->assertRedirect(route('admin.management.agencies'));
        $response->assertSessionHas('status', 'Agency and all its associated data have been completely removed.');

        // 9. Verify All Documents are Cleaned Up
        $this->assertNull(Agency::find($agency->id));
        $this->assertNull(User::find($user->id));
        $this->assertNull(Message::find($msgSent->id));
        $this->assertNull(Message::find($msgReceived->id));

        // Check assignments on the alert are empty
        $alert->refresh();
        $this->assertEmpty($alert->agency_assignments);

        // Cleanup Admin and Alert (independent records)
        $admin->delete();
        $alert->delete();
    }
}
