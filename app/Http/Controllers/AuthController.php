<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('partner.partner-login');
    }
    
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials)) {
            return back()->withErrors(['email' => 'Email atau password tidak sesuai.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        // Jika yang login adalah partner, arahkan ke keranjang atau landing partner
        if ($request->user()->role === 'partner') {
            return redirect()->intended(route('partner.dashboard')); // mengarahkan ke halaman keranjang partner
        }

        if ($request->user()->role === 'admin') {
            return redirect()->intended(route('admin.dashboard')); 
        }

        // Jika admin/biasa, kembalikan ke home
        return redirect()->intended('/');
    }

    public function showRegister(): View
    {
        // mengarahkan ke halaman register parter, jika ingin menjadi partner
        return view('partner.partner-register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'business_name' => ['required', 'max:150'],
            'name' => ['required', 'max:120'], 
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'whatsapp_number' => ['required', 'max:20'],
            'business_type' => ['required'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'partner',
        ]);

        Partner::create([
        'nama_partner' => $data['business_name'],
        'email' => $data['email'],
        'no_telepon' => $data['whatsapp_number'],
        'alamat' => '-', 
        'logo' => '-',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('partner.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function showForgotPassword(): View
    {
        return view('partner.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        try {
            $status = Password::sendResetLink($request->only('email'));
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withErrors(['email' => 'Email reset gagal dikirim. Periksa konfigurasi SMTP server lalu coba lagi.'])
                ->onlyInput('email');
        }

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', 'Link reset password sudah dikirim ke email Anda. Silakan cek inbox email Anda.');
        }

        if ($status === Password::RESET_THROTTLED) {
            return back()
                ->withErrors(['email' => 'Tunggu sebentar sebelum meminta link reset password lagi.'])
                ->onlyInput('email');
        }

        return back()
            ->withErrors(['email' => 'Email tidak terdaftar sebagai akun.'])
            ->onlyInput('email');
    }

    public function showResetPassword(Request $request, string $token): View
    {
        return view('partner.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('status', 'Password berhasil direset. Silakan login dengan password baru Anda.');
        }

        return back()
            ->withErrors(['email' => 'Token reset tidak valid atau sudah kedaluwarsa.'])
            ->onlyInput('email');
    }
}