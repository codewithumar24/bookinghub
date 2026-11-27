@component('mail::message')
# You're booked in! 🎉

Hi {{ $booking->customerName() }},

Your booking at **{{ $booking->business->name }}** is confirmed. Here are the details:

@component('mail::panel')
**{{ $booking->service->name }}**
Reference: {{ $booking->reference }}

**When:** {{ $localStart->format('l, F j, Y') }} at {{ $localStart->format('g:i A') }} ({{ $booking->business->timezone }})
**Duration:** {{ $booking->service->duration_min }} minutes
@if ($booking->staff)**With:** {{ $booking->staff->name }}@endif
**Price:** {{ $booking->service->priceFormatted() }}
@endcomponent

@if ($booking->customerEmail())
We'll send you a reminder before your appointment. If you need to make a change, you can manage this booking from your account.
@endif

@component('mail::button', ['url' => route('business.page', $booking->business)])
View {{ $booking->business->name }}
@endcomponent

Thanks for booking with us,
**{{ $booking->business->name }}**

@slot('subcopy')
If you didn't make this booking, please contact {{ $booking->business->name }} directly.
@endslot
@endcomponent
