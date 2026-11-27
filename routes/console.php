<?php

use App\Jobs\SendBookingReminder;
use App\Models\Booking;
use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Scheduled tasks
|--------------------------------------------------------------------------
| Register in cron with a single entry:
|   * * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
*/

// Every 15 minutes, queue reminders for bookings starting in the next reminder window.
Schedule::call(function () {
    $windowStart = now()->addHours(23);
    $windowEnd = now()->addHours(25); // ~24h ahead

    Booking::withoutGlobalScopes()
        ->whereNull('reminded_at')
        ->whereIn('status', ['pending', 'confirmed'])
        ->whereBetween('starts_at', [$windowStart, $windowEnd])
        ->pluck('id')
        ->each(fn ($id) => SendBookingReminder::dispatch($id));
})->everyFifteenMinutes()->name('queue-booking-reminders')->withoutOverlapping();

// Auto-mark past confirmed bookings as completed (so reviews unlock).
Schedule::call(function () {
    Booking::withoutGlobalScopes()
        ->where('status', 'confirmed')
        ->where('ends_at', '<', now())
        ->update(['status' => 'completed']);
})->hourly()->name('auto-complete-bookings');
