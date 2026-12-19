<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_contact_page_uses_contact_form_view(): void
    {
        $this->get(route('contact'))
            ->assertOk()
            ->assertViewIs('contact')
            ->assertSee('action="' . route('contact.send') . '"', false)
            ->assertSee('name="_token"', false);
    }

    public function test_guest_can_send_contact_message_to_admin(): void
    {
        $this->post(route('contact.send'), [
            'sender_name' => 'Budi Santoso',
            'sender_contact' => 'budi@example.com',
            'body' => 'Saya ingin bertanya tentang anggrek.',
        ])->assertRedirect();

        $this->assertDatabaseHas('messages', [
            'sender_name' => 'Budi Santoso',
            'sender_contact' => 'budi@example.com',
            'body' => 'Saya ingin bertanya tentang anggrek.',
            'is_read' => false,
        ]);

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.messages'))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Saya ingin bertanya tentang anggrek.');
    }

    public function test_contact_message_requires_a_valid_email_address(): void
    {
        foreach (['', 'bukan-email', '081234567890'] as $invalidContact) {
            $this->from(route('contact'))
                ->post(route('contact.send'), [
                    'sender_name' => 'Budi Santoso',
                    'sender_contact' => $invalidContact,
                    'body' => 'Saya ingin bertanya tentang anggrek.',
                ])
                ->assertRedirect(route('contact'))
                ->assertSessionHasErrors('sender_contact');
        }

        $this->assertDatabaseCount('messages', 0);
    }

    public function test_partner_contact_page_submits_message_to_admin_instead_of_mailto(): void
    {
        $partner = User::factory()->create(['role' => 'partner']);

        $this->actingAs($partner)
            ->get('/partner-contact')
            ->assertOk()
            ->assertSee('action="' . route('contact.send') . '"', false)
            ->assertDontSee('mailto:CilengkoOrchid@gmail.com');

        $this->actingAs($partner)
            ->post(route('contact.send'), [
                'sender_name' => 'Mitra Anggrek',
                'sender_contact' => 'mitra@example.com',
                'body' => 'Mohon info stok grosir.',
            ])->assertRedirect();

        $this->assertDatabaseHas('messages', [
            'sender_name' => 'Mitra Anggrek',
            'sender_contact' => 'mitra@example.com',
            'body' => 'Mohon info stok grosir.',
            'is_read' => false,
        ]);

        $this->assertSame(1, Message::count());
    }
}
