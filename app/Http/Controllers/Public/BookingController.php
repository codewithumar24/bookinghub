<?php

namespace App\Http\Controllers\Public;

use App\Actions\Booking\CreateBooking;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Business;
use App\Models\Service;
use App\Models\User;
use App\Services\Availability\SlotGenerator;
use App\Support\TenantContext;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /** Step 1–3: the animated booking widget for a service. */
    public function create(Business $business, Service $service)
    {
        abort_unless($business->status === 'active', 404);
        abort_unless($service->business_id === $business->id && $service->is_active, 404);

        $service->load('staff:id,name,avatar');

        return view('public.booking', compact('business', 'service'));
    }

    /** JSON: available slots for a date (called by the calendar via fetch). */
    public function slots(Request $request, Business $business, Service $service, SlotGenerator $slots): JsonResponse
    {
        $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
            'staff_id' => ['nullable', 'integer'],
        ]);

        $staff = null;
        if ($request->filled('staff_id')) {
            $staff = User::whereKey($request->integer('staff_id'))->first();
        }

        $available = TenantContext::withoutScope(
            fn () => $slots->forDate($business, $service, $request->date, $staff)
        );

        return response()->json([
            'date' => $request->date,
            'timezone' => $business->timezone,
            'slots' => $available->map(fn ($s) => [
                'time' => $s['start_local'],
                'end' => $s['end_local'],
                'start_utc' => $s['start_utc']->toIso8601String(),
                'staff_id' => $s['staff_id'],
            ])->values(),
        ]);
    }

    /** Commit the booking (double-booking-safe). */
    public function store(StoreBookingRequest $request, Business $business, Service $service, CreateBooking $create)
    {
        $startUtc = Carbon::parse($request->validated('start_utc'))->utc();

        $customer = $request->user();

        $booking = TenantContext::withoutScope(fn () => $create->handle(
            business: $business,
            service: $service,
            startUtc: $startUtc,
            customer: $customer,
            data: [
                'staff_id' => $request->validated('staff_id'),
                'guest_name' => $request->validated('guest_name'),
                'guest_email' => $request->validated('guest_email'),
                'guest_phone' => $request->validated('guest_phone'),
                'notes' => $request->validated('notes'),
                'source' => 'public',
            ],
        ));

        return redirect()->route('booking.confirmed', [
            'business' => $business->slug,
            'reference' => $booking->reference,
        ]);
    }

    public function confirmed(Business $business, string $reference)
    {
        $booking = TenantContext::withoutScope(fn () => \App\Models\Booking::where('business_id', $business->id)
            ->where('reference', $reference)
            ->with(['service', 'staff'])
            ->firstOrFail());

        return view('public.booking-confirmed', compact('business', 'booking'));
    }
}
