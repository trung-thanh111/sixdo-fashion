<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Contact;

class ContactTest extends TestCase
{
    /**
     * Test contact page load.
     */
    public function test_contact_page_renders_successfully(): void
    {
        $response = $this->get('/lien-he.html');

        $response->assertStatus(200);
        $response->assertSee('Liên hệ');
    }

    /**
     * Test contact form submission with valid data.
     */
    public function test_contact_submission_saves_to_database(): void
    {
        $data = [
            'contact_name' => 'John Doe',
            'contact_email' => 'john.doe@example.com',
            'contact_phone' => '0987654321',
            'contact_to' => '2',
            'contact_title' => 'Important Support Request',
            'message' => 'Please help me with my order.',
        ];

        $response = $this->from('/lien-he.html')->post('/lien-he.html', $data);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();

        $this->assertDatabaseHas('contacts', [
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'phone' => '0987654321',
            'type' => '2',
            'message' => "Tiêu đề: Important Support Request\n\nPlease help me with my order.",
        ]);
    }

    /**
     * Test contact form submission validation.
     */
    public function test_contact_submission_validation_fails(): void
    {
        $data = [
            'contact_name' => '',
            'contact_email' => 'invalid-email',
            'contact_phone' => '123',
            'contact_to' => '',
            'message' => '',
        ];

        $response = $this->post('/lien-he.html', $data);

        $response->assertSessionHasErrors([
            'contact_name',
            'contact_email',
            'contact_phone',
            'contact_to',
            'message',
        ]);
    }
}
