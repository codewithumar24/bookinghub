<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisteredUserController extends Controller
{
    public function create(Request $request)
    {
        // intent = customer | business (chosen on the landing CTA)
        $intent = $request->query('intent', 'customer');

        return view('auth.register', ['intent' => $intent]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:32'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'intent' => ['required', 'in:customer,business'],
            'business_name' => ['required_if:intent,business', 'nullable', 'string', 'max:160'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => Hash::make($data['password']),
            'timezone' => config('app.timezone'),
        ]);

        if ($data['intent'] === 'business') {
            $user->assignRole('business_owner');

            $business = Business::create([
                'owner_id' => $user->id,
                'name' => $data['business_name'],
                'status' => 'pending',
                'timezone' => config('app.timezone'),
                'trial_ends_at' => now()->addDays((int) env('BOOKINGHUB_TRIAL_DAYS', 14)),
            ]);
        } else {
            $user->assignRole('customer');
        }

        event(new Registered($user));
        Auth::login($user);

        return $data['intent'] === 'business'
            ? redirect()->route('business.onboarding')
            : redirect()->route('customer.dashboard');
    }
}
