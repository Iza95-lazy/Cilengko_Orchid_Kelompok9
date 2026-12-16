<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Message;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.admin', function ($view) {
            $view->with('unreadCount', Message::where('is_read', false)->count());
        });

        ResetPassword::toMailUsing(function ($notifiable, string $token) {
            $url = url(route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false));

            return (new MailMessage)
                ->subject('Reset Password - Cilengko Orchid')
                ->greeting('Halo ' . $notifiable->name . ',')
                ->line('Kami menerima permintaan untuk mereset password akun Cilengko Orchid Anda.')
                ->action('Reset Password', $url)
                ->line('Link reset ini berlaku selama ' . config('auth.passwords.' . config('auth.defaults.passwords') . '.expire') . ' menit.')
                ->line('Jika Anda tidak meminta reset password, abaikan email ini.');
        });
    }
}
