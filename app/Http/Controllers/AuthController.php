<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('partner-login');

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
            return redirect()->intended(route('cart.index')); // mengarahkan ke halaman keranjang partner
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
        return view('partner-register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'business_name' => ['required', 'max:150'],
            'name' => ['required', 'max:120'], 
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'whatsapp_number' => ['required', 'max:20'],
            'business_type' => ['required'],
            'password' => ['required', 'confirmed', Password::min(8)],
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

        // Setelah daftar, langsung ke keranjang
        return redirect()->route('cart.index');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}