<?php

namespace App\Http\Controllers\Customer;

use App\Actions\Booking\CancelBooking;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Support\TenantContext;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $bookings = TenantContext::withoutScope(fn () => Booking::where('customer_id', $user->id)
            ->with(['business', 'service', 'staff'])
            ->latest('starts_at')
            ->paginate(10));

        return view('customer.bookings.index', compact('bookings'));
    }

    public function show(Request $request, Booking $booking)
    {
        abort_unless($booking->customer_id === $request->user()->id, 403);

        $booking->load(['business', 'service', 'staff', 'payments']);

        return view('customer.bookings.show', compact('booking'));
    }

    public function cancel(Request $request, Booking $booking, CancelBooking $cancel)
    {
        abort_unless($booking->customer_id === $request->user()->id, 403);
        abort_unless($booking->isCancellable(), 422, 'This booking can no longer be cancelled.');

        $request->validate(['reason' => ['nullable', 'string', 'max:255']]);

        $result = $cancel->handle($booking, $request->input('reason'));

        return back()->with('status', $result['refund_due']
            ? 'Booking cancelled. A refund is on its way.'
            : 'Booking cancelled.');
    }
}
