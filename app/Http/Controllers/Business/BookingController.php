<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $bookings = Booking::with(['service', 'staff', 'customer'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest('starts_at')
            ->paginate(20)
            ->withQueryString();

        return view('business.bookings.index', compact('bookings', 'status'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,confirmed,completed,cancelled,no_show'],
        ]);

        $booking->update($data);

        return back()->with('status', 'Booking updated.');
    }
}
