<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_page_is_public_and_contact_link_is_in_both_public_menus(): void
    {
        $response = $this->get(route('contact.index'))
            ->assertOk()
            ->assertSee('<title>Contact</title>', false)
            ->assertSee('Name')
            ->assertSee('Email / Nomor HP / WhatsApp')
            ->assertSee('Subject')
            ->assertSee('Message')
            ->assertSee('action="'.route('contact.store').'"', false);

        $this->assertSame(
            2,
            substr_count($response->getContent(), 'href="'.route('contact.index').'"')
        );

        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $this->actingAs($admin)
            ->get(route('contact.index'))
            ->assertOk()
            ->assertSee('Send message');
    }

    public function test_guest_can_send_message_and_admin_messages_list_shows_it_unread(): void
    {
        $this->post(route('contact.store'), [
            'name' => 'Portfolio Visitor',
            'email' => 'visitor@example.test',
            'subject' => 'Collaboration',
            'message' => 'I would like to discuss a project.',
        ])
            ->assertRedirect(route('contact.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('contacts', [
            'name' => 'Portfolio Visitor',
            'email' => 'visitor@example.test',
            'subject' => 'Collaboration',
            'message' => 'I would like to discuss a project.',
            'is_read' => 0,
        ]);

        $contact = Contact::where('email', 'visitor@example.test')->firstOrFail();
        $this->assertFalse((bool) $contact->is_read);

        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $this->actingAs($admin)
            ->get(route('admin.contacts.index'))
            ->assertOk()
            ->assertSee('Portfolio Visitor')
            ->assertSee('Collaboration')
            ->assertSee('Belum dibaca');
    }

    public function test_phone_and_whatsapp_contact_values_are_accepted_and_saved(): void
    {
        $contactValues = [
            '+6281234567890',
            '+62 812-3456-7890',
        ];

        foreach ($contactValues as $index => $contactValue) {
            $this->post(route('contact.store'), [
                'name' => 'Phone Visitor '.$index,
                'email' => $contactValue,
                'subject' => 'Contact by phone',
                'message' => 'Please contact me using this number.',
            ])
                ->assertRedirect(route('contact.index'))
                ->assertSessionHas('success');

            $this->assertDatabaseHas('contacts', [
                'name' => 'Phone Visitor '.$index,
                'email' => $contactValue,
                'is_read' => 0,
            ]);
        }
    }

    public function test_contact_form_requires_all_fields(): void
    {
        $this->from(route('contact.index'))
            ->post(route('contact.store'), [])
            ->assertRedirect(route('contact.index'))
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->assertDatabaseCount('contacts', 0);
    }

    public function test_empty_contact_is_rejected_and_other_input_is_preserved(): void
    {
        $this->from(route('contact.index'))
            ->post(route('contact.store'), [
                'name' => 'Retained Visitor',
                'email' => '',
                'subject' => 'Retained subject',
                'message' => 'Retained message body',
            ])
            ->assertRedirect(route('contact.index'))
            ->assertSessionHasErrors('email');

        $this->get(route('contact.index'))
            ->assertOk()
            ->assertSee('value="Retained Visitor"', false)
            ->assertSee('value=""', false)
            ->assertSee('value="Retained subject"', false)
            ->assertSee('Retained message body');

        $this->assertDatabaseCount('contacts', 0);
    }
}
