<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Availability;
use App\Models\Feedback;
use App\Models\ResidentRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BarangaySystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render(): void
    {
        foreach (['/', '/login', '/register', '/announcements', '/availability', '/feedback'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_resident_can_register_and_submit_a_document_request(): void
    {
        $this->post('/register', [
            'name' => 'Test Resident',
            'username' => 'resident_test',
            'password' => 'TestOnly123',
            'password_confirmation' => 'TestOnly123',
            'address' => 'Test address',
            'contact' => '0000000000',
        ])->assertRedirect('/');

        $resident = User::where('username', 'resident_test')->firstOrFail();
        $this->assertAuthenticatedAs($resident);
        $this->get('/requests')->assertOk();

        $this->post('/requests', [
            'type' => 'Barangay Clearance',
            'purpose' => 'Employment application',
            'copies' => 1,
            'pickup_date' => now()->addDays(3)->toDateString(),
        ])->assertRedirect('/requests');

        $this->assertDatabaseHas('requests', [
            'user_id' => $resident->id,
            'type' => 'Barangay Clearance',
            'status' => 'Pending',
        ]);
    }

    public function test_resident_feedback_and_official_archive_restore_work(): void
    {
        $resident = User::create([
            'name' => 'Test Resident', 'username' => 'resident_test',
            'email' => 'resident_test@barangay.local', 'password' => 'TestOnly123',
            'role' => 'resident', 'address' => 'Test address',
        ]);
        $official = User::create([
            'name' => 'Test Captain', 'username' => 'captain_test',
            'email' => 'captain_test@barangay.local', 'password' => 'TestOnly123',
            'role' => 'official', 'position' => 'Barangay Captain',
        ]);

        $this->actingAs($resident)->post('/feedback', [
            'category' => 'Suggestion', 'message' => 'Please add a test notice.', 'anonymous' => '1',
        ])->assertRedirect();
        $feedback = Feedback::firstOrFail();
        $this->assertNull($feedback->user_id);

        $request = ResidentRequest::create([
            'reference' => 'BR-TEST-0001', 'user_id' => $resident->id,
            'type' => 'Barangay Clearance', 'purpose' => 'Testing', 'copies' => 1,
        ]);
        $this->actingAs($official)->get('/queue')->assertOk();
        $this->post('/archive/requests/'.$request->id, [])->assertRedirect();
        $this->assertNotNull($request->fresh()->archived_at);
        $this->get('/archives/requests')->assertOk();
        $this->post('/archives/requests/'.$request->id.'/restore', [])->assertRedirect();
        $this->assertNull($request->fresh()->archived_at);

        $this->patch('/feedback/'.$feedback->id.'/reply', ['reply' => 'Thank you.'])->assertRedirect();
        $this->assertDatabaseHas('feedback', ['id' => $feedback->id, 'reply' => 'Thank you.']);

        $this->patch('/requests/'.$request->id, [
            'status' => 'Processing',
            'remarks' => 'Your request is being reviewed.',
        ])->assertRedirect();
        $this->assertDatabaseHas('requests', [
            'id' => $request->id,
            'status' => 'Processing',
            'status_changed_by' => $official->id,
        ]);
        $this->assertNotNull($request->fresh()->status_changed_at);
    }

    public function test_official_can_post_and_archive_an_announcement(): void
    {
        $official = User::create([
            'name' => 'Test Official', 'username' => 'official_test',
            'email' => 'official_test@barangay.local', 'password' => 'TestOnly123',
            'role' => 'official', 'position' => 'Barangay Secretary',
        ]);
        $this->actingAs($official)->post('/announcements', [
            'title' => 'Test notice', 'body' => 'This is a test notice.', 'category' => 'Advisory',
        ])->assertRedirect();
        $announcement = Announcement::firstOrFail();
        $this->put('/announcements/'.$announcement->id, [
            'title' => 'Updated test notice',
            'body' => 'This notice has updated details.',
            'category' => 'Event',
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDays(2)->format('Y-m-d H:i:s'),
        ])->assertRedirect();
        $this->patch('/announcements/'.$announcement->id.'/pin')->assertRedirect();
        $this->assertDatabaseHas('announcements', [
            'id' => $announcement->id,
            'title' => 'Updated test notice',
            'category' => 'Event',
            'is_pinned' => true,
        ]);
        $this->post('/archive/announcements/'.$announcement->id, [])->assertRedirect();
        $this->assertNotNull($announcement->fresh()->archived_at);
        $this->post('/archives/announcements/'.$announcement->id.'/restore', [])->assertRedirect();
        $this->assertNull($announcement->fresh()->archived_at);
    }

    public function test_official_can_set_availability_and_residents_cannot_open_office_queue(): void
    {
        $resident = User::create([
            'name' => 'Test Resident', 'username' => 'resident_test',
            'email' => 'resident_test@barangay.local', 'password' => 'TestOnly123',
            'role' => 'resident', 'address' => 'Test address',
        ]);
        $official = User::create([
            'name' => 'Test Official', 'username' => 'official_test',
            'email' => 'official_test@barangay.local', 'password' => 'TestOnly123',
            'role' => 'official', 'position' => 'Secretary',
        ]);
        $this->actingAs($resident)->get('/queue')->assertForbidden();
        $this->actingAs($official)->get('/requests')->assertForbidden();
        $this->actingAs($official)->post('/availability', [
            'day' => now()->addDays(7)->toDateString(), 'status' => 'available', 'note' => 'Test schedule',
        ])->assertRedirect();
        $this->assertDatabaseHas('availability', ['official_id' => $official->id, 'status' => 'available']);
        $this->get('/availability')->assertOk();
    }

    public function test_request_attachments_are_private_and_only_visible_to_the_owner_and_officials(): void
    {
        Storage::fake('local');

        $resident = User::create([
            'name' => 'Test Resident', 'username' => 'resident_test',
            'email' => 'resident_test@barangay.local', 'password' => 'TestOnly123',
            'role' => 'resident', 'address' => 'Test address',
        ]);
        $otherResident = User::create([
            'name' => 'Other Resident', 'username' => 'other_resident',
            'email' => 'other_resident@barangay.local', 'password' => 'TestOnly123',
            'role' => 'resident', 'address' => 'Other address',
        ]);
        $official = User::create([
            'name' => 'Test Official', 'username' => 'official_test',
            'email' => 'official_test@barangay.local', 'password' => 'TestOnly123',
            'role' => 'official', 'position' => 'Secretary',
        ]);

        $this->actingAs($resident)->post('/requests', [
            'type' => 'Barangay Clearance',
            'purpose' => 'Employment application',
            'copies' => 1,
            'attachment' => UploadedFile::fake()->create('proof.pdf', 128, 'application/pdf'),
        ])->assertRedirect('/requests');

        $residentRequest = ResidentRequest::firstOrFail();
        Storage::disk('local')->assertExists($residentRequest->attachment_path);
        $this->get('/requests/'.$residentRequest->id.'/attachment')->assertOk()->assertDownload('proof.pdf');

        $this->actingAs($otherResident)
            ->get('/requests/'.$residentRequest->id.'/attachment')
            ->assertForbidden();

        $this->actingAs($official)
            ->get('/requests/'.$residentRequest->id.'/attachment')
            ->assertOk()
            ->assertDownload('proof.pdf');
    }

    public function test_request_update_polling_is_authenticated_and_does_not_return_private_records(): void
    {
        $resident = User::create([
            'name' => 'Test Resident', 'username' => 'resident_test',
            'email' => 'resident_test@barangay.local', 'password' => 'TestOnly123',
            'role' => 'resident', 'address' => 'Test address',
        ]);
        $this->getJson('/requests/updates')->assertUnauthorized();

        ResidentRequest::create([
            'reference' => 'BR-TEST-0001',
            'user_id' => $resident->id,
            'type' => 'Barangay Clearance',
            'purpose' => 'Testing updates',
            'copies' => 1,
        ]);

        $response = $this->actingAs($resident)
            ->getJson('/requests/updates?since='.urlencode(now()->subMinute()->toISOString()))
            ->assertOk()
            ->assertJsonPath('has_updates', true);

        $response->assertJsonMissingPath('requests');
        $response->assertJsonMissingPath('user');
    }
}
