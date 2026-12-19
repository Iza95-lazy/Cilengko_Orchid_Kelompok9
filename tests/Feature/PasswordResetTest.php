<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_forgot_password_page_can_be_rendered(): void
    {
        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('Forgot Password');
    }

    public function test_reset_link_is_sent_to_registered_email(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'partner@example.com',
            'role' => 'partner',
            'password' => Hash::make('oldpassword123'),
        ]);

        $response = $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => 'partner@example.com']);

        $response->assertRedirect(route('password.request'));
        $response->assertSessionHas('status');
        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_unknown_email_does_not_receive_reset_link(): void
    {
        Notification::fake();

        $response = $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => 'tidakada@example.com']);

        $response->assertRedirect(route('password.request'));
        $response->assertSessionHas('status', 'Jika email tersebut terdaftar, link reset password sudah dikirim. Silakan cek inbox email Anda.');
        $response->assertSessionHasNoErrors();
        Notification::assertNothingSent();
    }

    public function test_forgot_password_response_does_not_reveal_account_existence_or_broker_throttle(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'partner@example.com',
            'role' => 'partner',
        ]);
        $expectedMessage = 'Jika email tersebut terdaftar, link reset password sudah dikirim. Silakan cek inbox email Anda.';

        // Email terdaftar (terkirim), email terdaftar lagi (dibatasi broker),
        // dan email tidak terdaftar harus mendapat respons yang sama.
        foreach ([$user->email, $user->email, 'tidakada@example.com'] as $email) {
            $this->from(route('password.request'))
                ->post(route('password.email'), ['email' => $email])
                ->assertRedirect(route('password.request'))
                ->assertSessionHas('status', $expectedMessage)
                ->assertSessionHasNoErrors();
        }

        $this->assertCount(1, Notification::sent($user, ResetPassword::class));
    }

    public function test_password_can_be_reset_with_valid_token(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'partner@example.com',
            'role' => 'partner',
            'password' => Hash::make('oldpassword123'),
        ]);

        $this->post(route('password.email'), ['email' => $user->email]);

        $notification = Notification::sent($user, ResetPassword::class)->first();
        $this->assertNotNull($notification);

        $this->get(route('password.reset', [
            'token' => $notification->token,
            'email' => $user->email,
        ]))->assertOk()->assertSee('Reset Password');

        $response = $this->post(route('password.store'), [
            'token' => $notification->token,
            'email' => $user->email,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status');
        $this->assertTrue(Hash::check('newpassword123', $user->fresh()->password));

        $this->post('/partner-login', [
            'email' => $user->email,
            'password' => 'newpassword123',
        ])->assertRedirect(route('partner.dashboard'));
    }

    public function test_invalid_reset_token_is_rejected(): void
    {
        $user = User::factory()->create([
            'email' => 'partner@example.com',
            'role' => 'partner',
            'password' => Hash::make('oldpassword123'),
        ]);

        $response = $this->from(route('password.reset', [
            'token' => 'token-salah',
            'email' => $user->email,
        ]))->post(route('password.store'), [
            'token' => 'token-salah',
            'email' => $user->email,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertTrue(Hash::check('oldpassword123', $user->fresh()->password));
    }
}
