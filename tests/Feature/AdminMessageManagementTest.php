<?php

namespace Tests\Feature;

use App\Mail\ContactReplyMail;
use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminMessageManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function message(array $attributes = []): Message
    {
        return Message::create(array_merge([
            'sender_name' => 'Pengunjung',
            'sender_contact' => 'pengunjung@example.com',
            'body' => 'Isi pesan pengunjung.',
            'is_read' => false,
        ], $attributes));
    }

    public function test_messages_page_paginates_ten_per_page_and_keeps_search_query(): void
    {
        $admin = $this->admin();

        for ($i = 1; $i <= 12; $i++) {
            $this->message([
                'sender_name' => sprintf('Pengirim %02d', $i),
                'body' => 'Pesan ke-' . $i,
            ]);
        }

        $firstPage = $this->actingAs($admin)->get(route('admin.messages', [
            'search' => 'Pengirim',
        ]));

        $firstPage->assertOk()
            ->assertSee('Menampilkan 1&ndash;10 dari 12 pesan', false)
            ->assertSee('Pengirim 12')
            ->assertDontSee('Pengirim 01');

        $paginator = $firstPage->viewData('messages');
        $this->assertSame(12, $paginator->total());
        $this->assertSame(10, $paginator->perPage());
        $this->assertCount(10, $paginator->items());
        $this->assertStringContainsString('search=Pengirim', $paginator->nextPageUrl());

        $secondPage = $this->actingAs($admin)->get(route('admin.messages', [
            'search' => 'Pengirim',
            'page' => 2,
        ]));

        $secondPage->assertOk()
            ->assertSee('Menampilkan 11&ndash;12 dari 12 pesan', false)
            ->assertSee('Pengirim 02')
            ->assertSee('Pengirim 01')
            ->assertDontSee('Pengirim 12');

        $this->assertCount(2, $secondPage->viewData('messages')->items());
    }

    public function test_messages_can_be_searched_and_filtered_by_status(): void
    {
        $admin = $this->admin();

        $this->message([
            'sender_name' => 'Andi',
            'sender_contact' => 'andi@example.com',
            'body' => 'Tanya stok anggrek bulan.',
            'is_read' => false,
        ]);
        $this->message([
            'sender_name' => 'Budi',
            'sender_contact' => '081234567890',
            'body' => 'Info pengiriman pesanan.',
            'is_read' => true,
        ]);
        $this->message([
            'sender_name' => 'Citra',
            'sender_contact' => 'citra@example.com',
            'body' => 'Pesan ketiga.',
            'admin_reply' => 'Terima kasih sudah menghubungi kami.',
            'replied_at' => now(),
            'is_read' => true,
        ]);

        foreach ([
            'anggrek' => 'Andi',
            'Citra' => 'Citra',
            'Terima kasih' => 'Citra',
            'andi@example.com' => 'Andi',
        ] as $search => $expectedName) {
            $response = $this->actingAs($admin)->get(route('admin.messages', ['search' => $search]));
            $response->assertOk()
                ->assertSee($expectedName)
                ->assertSee('value="' . $search . '"', false);
            $this->assertSame(1, $response->viewData('messages')->total(), 'Pencarian gagal: ' . $search);
        }

        $unread = $this->actingAs($admin)->get(route('admin.messages', ['status' => 'unread']));
        $unread->assertOk()->assertSee('Andi')->assertDontSee('Budi');
        $this->assertSame(1, $unread->viewData('messages')->total());
        $this->assertSame([
            'all' => 3,
            'unread' => 1,
            'read' => 2,
            'replied' => 1,
        ], $unread->viewData('counts'));

        $read = $this->actingAs($admin)->get(route('admin.messages', ['status' => 'read']));
        $read->assertOk();
        $this->assertSame(2, $read->viewData('messages')->total());

        $replied = $this->actingAs($admin)->get(route('admin.messages', ['status' => 'replied']));
        $replied->assertOk()->assertSee('Citra')->assertDontSee('Andi');
        $this->assertSame(1, $replied->viewData('messages')->total());

        $invalid = $this->actingAs($admin)->get(route('admin.messages', ['status' => 'tidak-ada']));
        $invalid->assertOk();
        $this->assertSame('', $invalid->viewData('status'));
        $this->assertSame(3, $invalid->viewData('messages')->total());
    }

    public function test_admin_reply_is_saved_marked_read_and_emailed_to_valid_contact(): void
    {
        Mail::fake();

        $admin = $this->admin();
        $message = $this->message([
            'sender_name' => 'Andi',
            'sender_contact' => 'andi@example.com',
            'body' => 'Apakah stok anggrek tersedia?',
            'is_read' => false,
        ]);

        $this->actingAs($admin)
            ->from(route('admin.messages'))
            ->patch(route('admin.messages.reply', $message->id), [
                'admin_reply' => 'Stok tersedia, silakan order melalui katalog.',
            ])
            ->assertRedirect(route('admin.messages'))
            ->assertSessionHas('success', 'Balasan tersimpan dan dikirim ke email pengirim.');

        $message->refresh();
        $this->assertSame('Stok tersedia, silakan order melalui katalog.', $message->admin_reply);
        $this->assertNotNull($message->replied_at);
        $this->assertTrue($message->is_read);

        Mail::assertSent(ContactReplyMail::class, function (ContactReplyMail $mail) use ($message) {
            return $mail->hasTo('andi@example.com')
                && $mail->contactMessage->is($message);
        });

        $html = (new ContactReplyMail($message))->render();
        $this->assertStringContainsString('Andi', $html);
        $this->assertStringContainsString('Stok tersedia, silakan order melalui katalog.', $html);
        $this->assertStringContainsString('Apakah stok anggrek tersedia?', $html);
    }

    public function test_reply_to_non_email_contact_is_saved_without_sending_email(): void
    {
        Mail::fake();

        $admin = $this->admin();
        $message = $this->message([
            'sender_contact' => '081234567890',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.messages'))
            ->patch(route('admin.messages.reply', $message->id), [
                'admin_reply' => 'Kami hubungi lewat WhatsApp.',
            ])
            ->assertRedirect(route('admin.messages'))
            ->assertSessionHas('success');

        $this->assertSame('Kami hubungi lewat WhatsApp.', $message->fresh()->admin_reply);
        $this->assertTrue($message->fresh()->is_read);
        Mail::assertNothingSent();
    }

    public function test_empty_reply_clears_existing_reply_and_reply_is_validated(): void
    {
        Mail::fake();

        $admin = $this->admin();
        $message = $this->message([
            'admin_reply' => 'Balasan lama',
            'replied_at' => now(),
            'is_read' => true,
        ]);

        $this->actingAs($admin)
            ->from(route('admin.messages'))
            ->patch(route('admin.messages.reply', $message->id), [
                'admin_reply' => str_repeat('a', 2001),
            ])
            ->assertRedirect(route('admin.messages'))
            ->assertSessionHasErrors('admin_reply');

        $this->assertSame('Balasan lama', $message->fresh()->admin_reply);

        $this->actingAs($admin)
            ->from(route('admin.messages'))
            ->patch(route('admin.messages.reply', $message->id), [
                'admin_reply' => '   ',
            ])
            ->assertRedirect(route('admin.messages'))
            ->assertSessionHas('success');

        $this->assertNull($message->fresh()->admin_reply);
        $this->assertNull($message->fresh()->replied_at);
        Mail::assertNothingSent();
    }

    public function test_admin_can_delete_message(): void
    {
        $admin = $this->admin();
        $message = $this->message();

        $this->actingAs($admin)
            ->from(route('admin.messages'))
            ->delete(route('admin.messages.destroy', $message->id))
            ->assertRedirect(route('admin.messages'))
            ->assertSessionHas('success', 'Pesan berhasil dihapus.');

        $this->assertDatabaseMissing('messages', ['id' => $message->id]);
    }

    public function test_only_admin_can_access_message_management_actions(): void
    {
        $message = $this->message();
        $partner = User::factory()->create(['role' => 'partner']);

        $this->get(route('admin.messages'))->assertRedirect(route('login'));
        $this->patch(route('admin.messages.reply', $message->id), ['admin_reply' => 'X'])
            ->assertRedirect(route('login'));
        $this->delete(route('admin.messages.destroy', $message->id))->assertRedirect(route('login'));

        $this->actingAs($partner)->get(route('admin.messages'))->assertForbidden();
        $this->actingAs($partner)
            ->patch(route('admin.messages.reply', $message->id), ['admin_reply' => 'X'])
            ->assertForbidden();
        $this->actingAs($partner)
            ->delete(route('admin.messages.destroy', $message->id))
            ->assertForbidden();

        $this->assertDatabaseHas('messages', [
            'id' => $message->id,
            'admin_reply' => null,
        ]);
    }
}
