<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class GoogleAuthController extends Controller
{
    /**
     * Redirect user to Google OAuth page.
     */
    public function redirectToGoogle(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle callback from Google.
     */
    public function handleGoogleCallback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect()->route('login')->withErrors(['login' => 'Gagal login menggunakan Google. Silakan coba kembali.']);
        }

        // Cari user berdasarkan email
        $user = User::query()->where('email', $googleUser->getEmail())->first();

        if ($user) {
            // Jika user ada, login langsung
            Auth::login($user);
        } else {
            // Jika user belum terdaftar, buat user baru
            $username = Str::slug($googleUser->getName(), '') . rand(100, 999);
            
            // Check uniqueness of username
            while (User::query()->where('username', $username)->exists()) {
                $username = Str::slug($googleUser->getName(), '') . rand(100, 999);
            }

            $user = User::create([
                'username' => $username,
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'password' => Hash::make(Str::random(16)),
                'role' => 'user',
            ]);

            Auth::login($user);
        }

        return redirect()->intended(route('dashboard'));
    }
}
