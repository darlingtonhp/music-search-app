<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    public function redirectToAuth()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleAuthCallback(Request $request)
    {
        try {
            $socialiteUser = Socialite::driver('google')->user();
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->route('login')->with('error', 'Google sign in failed. Please try again.');
        }

        $email = $socialiteUser->getEmail();

        if (! $email) {
            return redirect()->route('login')->with('error', 'Google account email is required to sign in.');
        }

        $user = User::firstWhere('email', $email);

        if (!$user) {
            $user = User::create([
                'name' => $socialiteUser->getName() ?: 'Google User',
                'email' => $email,
                'google_id' => $socialiteUser->getId(),
                'avatar' => $socialiteUser->getAvatar(),
                'email_verified_at' => now(),
                'password' => Str::password(32),
            ]);
        } else {
            $user->forceFill([
                'google_id' => $socialiteUser->getId(),
                'avatar' => $socialiteUser->getAvatar(),
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();
        }

        auth()->login($user, true);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }
}
