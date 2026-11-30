<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ContactAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_admins_can_open_contact_list_and_detail(): void
    {
        $contactId = $this->createContact();

        $this->get(route('admin.contacts.index'))->assertRedirect(route('login'));
        $this->get(route('admin.contacts.show', $contactId))->assertRedirect(route('login'));
        $this->delete(route('admin.contacts.destroy', $contactId))->assertRedirect(route('login'));

        $user = User::factory()->create();
        $this->actingAs($user);

        $this->get(route('admin.contacts.index'))->assertForbidden();
        $this->get(route('admin.contacts.show', $contactId))->assertForbidden();
        $this->delete(route('admin.contacts.destroy', $contactId))->assertForbidden();
    }

    public function test_admin_can_list_contact_messages_and_mark_one_as_read(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $contactId = $this->createContact();

        $response = $this->actingAs($admin)
            ->get(route('admin.contacts.index'))
            ->assertOk()
            ->assertSee('Sender Name')
            ->assertSee('Sender Subject')
            ->assertSee(route('admin.contacts.show', $contactId))
            ->assertSee('Lihat Pesan')
            ->assertSee('Hapus')
            ->assertSee('action="'.route('admin.contacts.destroy', $contactId).'"', false)
            ->assertSee('Kontak')
            ->assertSee('Belum dibaca');

        $this->assertLessThan(
            strpos($response->getContent(), 'Lihat Pesan'),
            strpos($response->getContent(), 'Belum dibaca')
        );
        $this->assertSame(
            2,
            substr_count($response->getContent(), 'href="'.route('admin.contacts.show', $contactId).'"')
        );

        $this->get(route('admin.contacts.show', $contactId))
            ->assertOk()
            ->assertSee('Sender Message')
            ->assertSee(route('admin.contacts.index'));

        $this->assertDatabaseHas('contacts', [
            'id' => $contactId,
            'is_read' => true,
        ]);
    }

    public function test_admin_can_delete_a_contact_message(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $contactId = $this->createContact();
        $otherContactId = $this->createContact();

        $this->actingAs($admin)
            ->delete(route('admin.contacts.destroy', $contactId))
            ->assertRedirect(route('admin.contacts.index'))
            ->assertSessionHas('success', 'Pesan berhasil dihapus.');

        $this->assertDatabaseMissing('contacts', ['id' => $contactId]);
        $this->assertDatabaseHas('contacts', ['id' => $otherContactId]);
    }

    private function createContact(): int
    {
        return DB::table('contacts')->insertGetId([
            'name' => 'Sender Name',
            'email' => 'sender@example.test',
            'subject' => 'Sender Subject',
            'message' => 'Sender Message',
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
