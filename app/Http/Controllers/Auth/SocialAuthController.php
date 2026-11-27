<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

/**
 * OAuth social login (Google out of the box; add drivers in config/services.php).
 * Requires laravel/socialite and provider credentials in .env. If credentials
 * are missing the flow fails gracefully back to the login screen.
 */
class SocialAuthController extends Controller
{
    private const ALLOWED = ['google'];

    public function redirect(string $provider)
    {
        abort_unless(in_array($provider, self::ALLOWED, true), 404);

        try {
            return Socialite::driver($provider)->redirect();
        } catch (Throwable $e) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Social login is not configured yet. Add your '.$provider.' credentials to .env.']);
        }
    }

    public function callback(string $provider)
    {
        abort_unless(in_array($provider, self::ALLOWED, true), 404);

        try {
            $social = Socialite::driver($provider)->user();
        } catch (Throwable $e) {
            return redirect()->route('login')
                ->withErrors(['email' => 'We could not complete the social sign-in. Please try again.']);
        }

        $user = User::firstOrCreate(
            ['email' => $social->getEmail()],
            [
                'name' => $social->getName() ?: Str::before((string) $social->getEmail(), '@'),
                'password' => bcrypt(Str::random(32)),
                'avatar' => $social->getAvatar(),
                'email_verified_at' => now(),
            ]
        );

        if ($user->roles->isEmpty()) {
            $user->assignRole('customer');
        }

        Auth::login($user, remember: true);

        return redirect()->route('dashboard.redirect');
    }
}
