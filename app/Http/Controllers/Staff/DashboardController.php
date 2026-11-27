<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Tenant scope active; further constrain to this staff member only.
        $userId = $request->user()->id;

        $today = Booking::where('staff_id', $userId)
            ->whereDate('starts_at', today())
            ->with(['service', 'customer'])
            ->orderBy('starts_at')->get();

        $week = Booking::where('staff_id', $userId)
            ->whereBetween('starts_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->with(['service', 'customer'])
            ->orderBy('starts_at')->get()
            ->groupBy(fn ($b) => $b->starts_at->format('l'));

        return view('staff.dashboard', compact('today', 'week'));
    }

    public function complete(Request $request, Booking $booking)
    {
        abort_unless($booking->staff_id === $request->user()->id, 403);

        $request->validate(['status' => ['required', 'in:completed,no_show']]);
        $booking->update(['status' => $request->status]);

        return back()->with('status', 'Updated.');
    }
}
