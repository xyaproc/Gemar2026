<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Event;
use App\Models\Program;
use App\Models\DonationCampaign;
use App\Models\EventRegistration;
use App\Models\Donation;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TransactionRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitor_can_register_for_an_active_event(): void
    {
        $program = Program::create([
            'name' => 'Program Test',
            'slug' => 'program-test',
            'description' => 'Test program description',
            'target' => 10,
            'status' => 'active',
        ]);

        $event = Event::create([
            'program_id' => $program->id,
            'name' => 'Event Test',
            'slug' => 'event-test',
            'description' => 'Test event description',
            'status' => 'upcoming',
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(5)->addHours(2),
            'location' => 'Test Location',
        ]);

        $payload = [
            'name' => 'John Doe',
            'email' => 'johndoe@example.com',
            'phone' => '08123456789',
            'organization' => 'Test Org',
        ];

        $user = \App\Models\User::create([
            'name' => 'John Doe',
            'email' => 'johndoe@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
        ]);

        $member = \App\Models\Member::create([
            'user_id' => $user->id,
            'full_name' => 'John Doe',
            'phone' => '08123456789',
            'birth_date' => '2000-01-01',
            'age' => 24,
            'gender' => 'Laki-laki',
            'institution' => 'Test Org',
            'province' => 'DKI Jakarta',
            'city_domicile' => 'Jakarta Selatan',
            'status' => 'approved',
        ]);

        $user = $user->fresh();
        $response = $this->actingAs($user)->post(route('events.register', $event->slug), $payload);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('event_registrations', [
            'event_id' => $event->id,
            'name' => 'John Doe',
            'email' => 'johndoe@example.com',
            'phone' => '08123456789',
            'organization' => 'Test Org',
            'status' => 'registered',
        ]);
    }

    public function test_visitor_can_submit_donation_confirmation(): void
    {
        Storage::fake('public');

        $campaign = DonationCampaign::create([
            'title' => 'Campaign Test',
            'slug' => 'campaign-test',
            'description' => 'Test campaign description',
            'target_amount' => 1000000,
            'raised_amount' => 0,
            'status' => 'active',
            'end_date' => now()->addMonth(),
        ]);

        $file = UploadedFile::fake()->image('proof.jpg');

        $payload = [
            'campaign_id' => $campaign->id,
            'contributor_name' => 'Jane Doe',
            'contributor_email' => 'janedoe@example.com',
            'contributor_phone' => '08223456789',
            'amount' => 50000,
            'payment_method' => 'bank_transfer',
            'bank_name' => 'BCA',
            'proof_of_payment' => $file,
        ];

        $response = $this->post(route('confirm-donation'), $payload);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Assert file storage
        $donation = Donation::first();
        $this->assertNotNull($donation);
        $this->assertEquals('pending', $donation->status);
        $this->assertEquals('Jane Doe', $donation->contributor_name);
        
        Storage::disk('public')->assertExists($donation->proof_of_payment);
    }
}
