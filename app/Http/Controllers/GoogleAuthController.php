<?php

namespace App\Http\Controllers;

use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Exception;

class GoogleAuthController extends Controller
{
    // I-redirect ang user pakadto sa Google Login page
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // Saluon ang data pagbalik halin sa Google
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // I-check kung may ara na sang user nga same email ukon google_id
            $user = User::where('google_id', $googleUser->id)
                        ->orWhere('email', $googleUser->email)
                        ->first();

            if (!$user) {
                // Kung wala pa record, i-create ang bag-o nga user (D1)
                $user = User::create([
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'google_id' => $googleUser->id,
                    'password' => null // Blanko kay Google ang gamit
                ]);
            } else {
                // Kung may existing account via email, i-update lang ang google_id
                $user->update([
                    'google_id' => $googleUser->id
                ]);
            }

            // I-login ang user
            Auth::login($user);

            // I-redirect sa dashboard
            return redirect()->intended('/dashboard');

        } catch (Exception $e) {
            return redirect('/login')->with('error', 'May problema sa pag-login gamit ang Google.');
        }
    }
}