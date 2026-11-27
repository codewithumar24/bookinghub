<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Models\StaffProfile;
use App\Models\User;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $business = $request->attributes->get('business');
        $staff = StaffProfile::with('user')->where('is_active', true)->get();

        return view('business.staff.index', compact('staff', 'business'));
    }

    public function store(Request $request)
    {
        $business = $request->attributes->get('business');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'title' => ['nullable', 'string', 'max:120'],
            'bio' => ['nullable', 'string', 'max:1000'],
        ]);

        TenantContext::withoutScope(function () use ($data, $business) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                ['name' => $data['name'], 'password' => Hash::make(Str::random(24))]
            );
            $user->assignRole('staff');

            $business->staff()->syncWithoutDetaching([
                $user->id => ['role' => 'staff', 'invited_at' => now(), 'accepted_at' => now()],
            ]);

            StaffProfile::updateOrCreate(
                ['user_id' => $user->id, 'business_id' => $business->id],
                ['title' => $data['title'] ?? null, 'bio' => $data['bio'] ?? null, 'is_active' => true]
            );
        });

        return back()->with('status', 'Staff member added.');
    }

    public function destroy(Request $request, StaffProfile $staff)
    {
        $staff->update(['is_active' => false]);

        return back()->with('status', 'Staff member deactivated.');
    }
}
