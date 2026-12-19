<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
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
        // Rate limiter untuk route autentikasi dan form publik.
        RateLimiter::for('login', function (Request $request) {
            $email = $request->input('email');
            $identifier = is_string($email) ? Str::lower(trim($email)) : '';

            return Limit::perMinute(5)->by('login:' . $identifier . '|' . $request->ip());
        });

        RateLimiter::for('register', function (Request $request) {
            return Limit::perMinute(5)->by('register:' . $request->ip());
        });

        RateLimiter::for('password-forgot', function (Request $request) {
            return Limit::perMinute(3)->by('password-forgot:' . $request->ip());
        });

        RateLimiter::for('password-reset', function (Request $request) {
            return Limit::perMinute(5)->by('password-reset:' . $request->ip());
        });

        RateLimiter::for('contact', function (Request $request) {
            return Limit::perMinute(5)->by('contact:' . $request->ip());
        });

        RateLimiter::for('review', function (Request $request) {
            $key = $request->user() ? 'user:' . $request->user()->getAuthIdentifier() : 'ip:' . $request->ip();

            return Limit::perMinute(5)->by('review:' . $key);
        });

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
