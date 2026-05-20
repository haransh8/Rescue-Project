<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Agency;
use App\Models\Alert;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class PublicSOSAlertTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'mongodb']);
        config(['database.connections.mongodb.database' => 'rescue_platform']);
        
        // Prevent actual email sending during tests
        Mail::fake();
    }

    public function test_public_sos_alert_dispatches_to_all_approved_agencies()
    {
        // 1. Create three approved agencies of different types
        $approvedFire = Agency::create([
            'name'            => 'Test Fire Service',
            'type'            => 'fire',
            'registration_no' => 'REG-' . uniqid(),
            'status'          => 'approved',
        ]);

        $approvedMedical = Agency::create([
            'name'            => 'Test Medical Service',
            'type'            => 'medical',
            'registration_no' => 'REG-' . uniqid(),
            'status'          => 'approved',
        ]);

        $approvedPolice = Agency::create([
            'name'            => 'Test Police Force',
            'type'            => 'police',
            'registration_no' => 'REG-' . uniqid(),
            'status'          => 'approved',
        ]);

        // 2. Create one pending agency
        $pendingAgency = Agency::create([
            'name'            => 'Test Pending Service',
            'type'            => 'rescue',
            'registration_no' => 'REG-' . uniqid(),
            'status'          => 'pending',
        ]);

        // 3. Post a new emergency alert targeting a specific type (e.g. fire)
        $payload = [
            'type'          => 'fire',
            'title'         => 'Major blaze at building 2',
            'description'   => 'Heavy black smoke rising.',
            'lat'           => 13.0827,
            'lng'           => 80.2707,
            'reporter_name' => 'John Doe',
            'contact'       => '1234567890',
        ];

        $response = $this->post(route('emergency.store'), $payload);

        // 4. Assert response is successful and renders the confirmation view
        $response->assertStatus(200);
        $response->assertViewIs('emergency.confirmation');

        // 5. Verify the Alert document is in the database and source is set to public
        $alert = Alert::orderBy('created_at', 'desc')->first();
        $this->assertNotNull($alert);
        $this->assertEquals('[PUBLIC SOS] Major blaze at building 2', $alert->title);
        $this->assertEquals('public', $alert->source);

        // 6. Verify that it was attached to all three approved agencies
        $attachedAgencyIds = collect($alert->agency_assignments)->pluck('agency_id')->all();
        $this->assertContains($approvedFire->id, $attachedAgencyIds);
        $this->assertContains($approvedMedical->id, $attachedAgencyIds);
        $this->assertContains($approvedPolice->id, $attachedAgencyIds);
        
        // 7. Verify pending agency did NOT receive the alert
        $this->assertNotContains($pendingAgency->id, $attachedAgencyIds);

        // Cleanup
        $approvedFire->delete();
        $approvedMedical->delete();
        $approvedPolice->delete();
        $pendingAgency->delete();
        $alert->delete();
    }
}
