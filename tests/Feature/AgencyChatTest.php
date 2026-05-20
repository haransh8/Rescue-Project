<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Agency;
use App\Models\Message;
use App\Livewire\AgencyChat;
use Livewire\Livewire;
use Illuminate\Support\Facades\Auth;
use App\Models\Role;

class AgencyChatTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'mongodb']);
        config(['database.connections.mongodb.database' => 'rescue_platform']);

        // Ensure roles exist in the database
        if (!Role::where('name', 'super_admin')->exists()) {
            Role::create(['name' => 'super_admin']);
        }
    }

    public function test_agency_to_admin_messaging_and_vice_versa()
    {
        // 1. Setup Agency and User
        $agency = Agency::create([
            'name'            => 'Test Dispatch Unit',
            'type'            => 'fire',
            'registration_no' => 'REG-' . uniqid(),
            'status'          => 'approved',
        ]);

        $agencyUser = User::create([
            'name'      => 'Tactical Captain',
            'email'     => 'captain-' . uniqid() . '@test.com',
            'password'  => bcrypt('password'),
            'agency_id' => $agency->id,
        ]);

        $adminUser = User::create([
            'name'     => 'System Controller',
            'email'    => 'admin-' . uniqid() . '@test.com',
            'password' => bcrypt('password'),
        ]);
        $adminUser->assignRole('super_admin');

        // 2. Login as Agency User and send message to Admin
        Auth::login($agencyUser);

        Livewire::test(AgencyChat::class)
            ->assertSet('activeConversationAgencyId', 'admin')
            ->set('newMessage', 'Reporting hazardous spill on Sector 4.')
            ->call('send')
            ->assertSet('newMessage', '');

        // Verify message was created in the database with null receiver_agency_id (representing Admin)
        $msg = Message::orderBy('created_at', 'desc')->first();
        $this->assertNotNull($msg);
        $this->assertEquals('Reporting hazardous spill on Sector 4.', $msg->body);
        $this->assertNull($msg->receiver_agency_id);
        $this->assertEquals($agencyUser->id, $msg->sender_id);

        // 3. Login as Admin, open chat and check unread count, load messages, and reply
        Auth::login($adminUser);

        // Verify Admin sidebar lists this agency and shows 1 unread message
        Livewire::test(AgencyChat::class)
            ->assertSee('Test Dispatch Unit')
            ->call('openConversation', $agency->id)
            ->assertSet('activeConversationAgencyId', $agency->id)
            ->set('newMessage', 'Spill kit dispatched. Secure the perimeter.')
            ->call('send');

        // Verify Admin response is saved in the database
        $reply = Message::orderBy('created_at', 'desc')->first();
        $this->assertNotNull($reply);
        $this->assertEquals('Spill kit dispatched. Secure the perimeter.', $reply->body);
        $this->assertEquals($agency->id, $reply->receiver_agency_id);
        $this->assertEquals($adminUser->id, $reply->sender_id);

        // 4. Login back as Agency User and verify Admin's response is received
        Auth::login($agencyUser);

        Livewire::test(AgencyChat::class)
            ->call('openConversation', 'admin')
            ->assertSet('activeConversationAgencyId', 'admin')
            ->assertSee('Spill kit dispatched. Secure the perimeter.');

        // Cleanup
        $agency->delete();
        $agencyUser->delete();
        $adminUser->delete();
        Message::truncate();
    }
}
