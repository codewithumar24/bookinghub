<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Support\TenantContext;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return TenantContext::withoutScope(function () use ($user) {
            $upcoming = Booking::where('customer_id', $user->id)
                ->upcoming()
                ->with(['business', 'service', 'staff'])
                ->orderBy('starts_at')
                ->take(5)->get();

            $past = Booking::where('customer_id', $user->id)
                ->whereIn('status', ['completed', 'cancelled', 'no_show'])
                ->with(['business', 'service'])
                ->latest('starts_at')
                ->take(5)->get();

            $stats = [
                'upcoming' => Booking::where('customer_id', $user->id)->upcoming()->count(),
                'completed' => Booking::where('customer_id', $user->id)->where('status', 'completed')->count(),
            ];

            return view('customer.dashboard', compact('upcoming', 'past', 'stats'));
        });
    }
}
