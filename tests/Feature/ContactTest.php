<?php

namespace Tests\Feature;

use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ContactTest extends TestCase
{
     use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_contact_can_be_created(): void
    {
        $response = $this->post('/contacts',
        [
            'name' => 'Shahrukh',
            'email' => 'shahrukh@example.com',
            'message' => 'This is a test message.'
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('contacts', [
            'email' => 'shahrukh@example.com',
        ]);
    }

    public function test_contact_name_is_required()
    {
        $response = $this->post('/contacts', [
            'name' => '',
            'email' => 'test@test.com',
            'message' => 'Test Message'
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_contacts_index_page_loads()
    {
        $response = $this->get('/contacts');

        $response->assertStatus(200);
    }

    public function test_contact_can_be_updated()
    {
        $contact = Contact::factory()->create();

        $response = $this->put("/contacts/{$contact->id}", [
            'name' => 'Updated Name',
            'email' => $contact->email,
            'message' => 'Updated Message'
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('contacts', [
            'id' => $contact->id,
            'name' => 'Updated Name'
        ]);
    }

    public function test_contact_can_be_deleted()
    {
        $contact = Contact::factory()->create();

        $response = $this->delete("/contacts/{$contact->id}");

        $response->assertRedirect();

        $this->assertDatabaseMissing('contacts', [
            'id' => $contact->id
        ]);
    }
}
