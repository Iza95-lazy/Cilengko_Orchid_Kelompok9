<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\Testimoni;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RateLimitingTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        $user = User::factory()->create([
            'email' => 'partner@example.com',
            'password' => Hash::make('password123'),
            'role' => 'partner',
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->from(route('login'))
                ->post('/partner-login', [
                    'email' => $user->email,
                    'password' => 'password-salah',
                ])
                ->assertRedirect(route('login'))
                ->assertSessionHasErrors('email');
        }

        $this->assertGuest();

        $this->from(route('login'))
            ->post('/partner-login', [
                'email' => $user->email,
                'password' => 'password123',
            ])
            ->assertStatus(429);

        $this->assertGuest();
    }

    public function test_registration_is_rate_limited_per_ip(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->from(route('register'))
                ->post('/partner-register', [])
                ->assertRedirect(route('register'))
                ->assertSessionHasErrors(['business_name', 'name', 'email', 'password']);
        }

        $this->from(route('register'))
            ->post('/partner-register', [])
            ->assertStatus(429);
    }

    public function test_forgot_password_is_rate_limited_after_three_attempts(): void
    {
        Notification::fake();

        for ($i = 0; $i < 3; $i++) {
            $this->from(route('password.request'))
                ->post(route('password.email'), ['email' => 'tidakada@example.com'])
                ->assertRedirect(route('password.request'))
                ->assertSessionHas('status');
        }

        $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => 'tidakada@example.com'])
            ->assertStatus(429);
    }

    public function test_reset_password_is_rate_limited(): void
    {
        $resetUrl = route('password.reset', [
            'token' => 'token-salah',
            'email' => 'partner@example.com',
        ]);
        $payload = [
            'token' => 'token-salah',
            'email' => 'partner@example.com',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ];

        for ($i = 0; $i < 5; $i++) {
            $this->from($resetUrl)
                ->post(route('password.store'), $payload)
                ->assertRedirect($resetUrl)
                ->assertSessionHasErrors('email');
        }

        $this->from($resetUrl)
            ->post(route('password.store'), $payload)
            ->assertStatus(429);
    }

    public function test_contact_form_is_rate_limited_to_prevent_spam(): void
    {
        $payload = [
            'sender_name' => 'Budi Santoso',
            'sender_contact' => 'budi@example.com',
            'body' => 'Pesan uji coba dari form kontak.',
        ];

        for ($i = 0; $i < 5; $i++) {
            $this->from(route('contact'))
                ->post(route('contact.send'), $payload)
                ->assertRedirect(route('contact'))
                ->assertSessionHasNoErrors();
        }

        $this->assertSame(5, Message::count());

        $this->from(route('contact'))
            ->post(route('contact.send'), $payload)
            ->assertStatus(429);

        $this->assertSame(5, Message::count());
    }

    public function test_review_submission_is_rate_limited_per_user(): void
    {
        $partner = User::factory()->create(['role' => 'partner']);
        $payload = [
            'role' => 'Florist',
            'isi_ulasan' => 'Ulasan uji coba untuk cek rate limit.',
            'rating' => 5,
        ];

        for ($i = 0; $i < 5; $i++) {
            $this->actingAs($partner)
                ->from('/')
                ->post(route('review.store'), $payload)
                ->assertRedirect('/')
                ->assertSessionHas('review_success');
        }

        $this->assertSame(5, Testimoni::count());

        $this->actingAs($partner)
            ->from('/')
            ->post(route('review.store'), $payload)
            ->assertStatus(429);

        $this->assertSame(5, Testimoni::count());

        // Pengguna lain tetap bisa mengirim ulasan (limit dihitung per akun).
        $otherPartner = User::factory()->create(['role' => 'partner']);

        $this->actingAs($otherPartner)
            ->from('/')
            ->post(route('review.store'), $payload)
            ->assertRedirect('/')
            ->assertSessionHas('review_success');

        $this->assertSame(6, Testimoni::count());
    }
}
