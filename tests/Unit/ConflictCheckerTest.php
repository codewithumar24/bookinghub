<?php

namespace Tests\Unit;

use App\Models\Booking;
use App\Services\Availability\ConflictChecker;
use Illuminate\Support\Collection;
use PHPUnit\Framework\TestCase;

/**
 * Pure unit tests for the overlap logic at the heart of the availability
 * engine. No database — we hand-build lightweight Booking models and assert
 * the half-open interval maths and buffer padding behave correctly.
 */
class ConflictCheckerTest extends TestCase
{
    private function booking(string $start, string $end, int $staffId = 1, int $bufferBefore = 0, int $bufferAfter = 0): Booking
    {
        $b = new Booking();
        $b->id = random_int(1, 99999);
        $b->staff_id = $staffId;
        $b->resource_id = null;
        $b->starts_at = \Illuminate\Support\Carbon::parse($start, 'UTC');
        $b->ends_at = \Illuminate\Support\Carbon::parse($end, 'UTC');
        // Attach a service stub so buffer lookups resolve.
        $service = new \App\Models\Service();
        $service->buffer_before = $bufferBefore;
        $service->buffer_after = $bufferAfter;
        $b->setRelation('service', $service);

        return $b;
    }

    private function checker(): ConflictChecker
    {
        return new ConflictChecker();
    }

    public function test_overlapping_bookings_for_same_staff_conflict(): void
    {
        $existing = new Collection([
            $this->booking('2026-06-01 10:00:00', '2026-06-01 11:00:00', staffId: 5),
        ]);

        $conflict = $this->checker()->hasConflict(
            businessId: 1, staffId: 5, resourceId: null,
            start: \Illuminate\Support\Carbon::parse('2026-06-01 10:30:00', 'UTC'),
            end: \Illuminate\Support\Carbon::parse('2026-06-01 11:30:00', 'UTC'),
            existing: $existing,
        );

        $this->assertTrue($conflict);
    }

    public function test_back_to_back_bookings_do_not_conflict(): void
    {
        // Half-open intervals: a 10-11 booking should NOT block an 11-12 one.
        $existing = new Collection([
            $this->booking('2026-06-01 10:00:00', '2026-06-01 11:00:00', staffId: 5),
        ]);

        $conflict = $this->checker()->hasConflict(
            businessId: 1, staffId: 5, resourceId: null,
            start: \Illuminate\Support\Carbon::parse('2026-06-01 11:00:00', 'UTC'),
            end: \Illuminate\Support\Carbon::parse('2026-06-01 12:00:00', 'UTC'),
            existing: $existing,
        );

        $this->assertFalse($conflict);
    }

    public function test_different_staff_never_conflict(): void
    {
        $existing = new Collection([
            $this->booking('2026-06-01 10:00:00', '2026-06-01 11:00:00', staffId: 5),
        ]);

        $conflict = $this->checker()->hasConflict(
            businessId: 1, staffId: 9, resourceId: null,
            start: \Illuminate\Support\Carbon::parse('2026-06-01 10:30:00', 'UTC'),
            end: \Illuminate\Support\Carbon::parse('2026-06-01 11:30:00', 'UTC'),
            existing: $existing,
        );

        $this->assertFalse($conflict);
    }

    public function test_buffer_padding_creates_conflict(): void
    {
        // Existing 10-11 booking with a 15-min after-buffer should block a
        // new booking starting at 11:10 for the same staff.
        $existing = new Collection([
            $this->booking('2026-06-01 10:00:00', '2026-06-01 11:00:00', staffId: 5, bufferAfter: 15),
        ]);

        $conflict = $this->checker()->hasConflict(
            businessId: 1, staffId: 5, resourceId: null,
            start: \Illuminate\Support\Carbon::parse('2026-06-01 11:10:00', 'UTC'),
            end: \Illuminate\Support\Carbon::parse('2026-06-01 11:40:00', 'UTC'),
            existing: $existing,
        );

        $this->assertTrue($conflict);
    }

    public function test_ignore_booking_id_excludes_self(): void
    {
        $self = $this->booking('2026-06-01 10:00:00', '2026-06-01 11:00:00', staffId: 5);
        $existing = new Collection([$self]);

        // Rescheduling the same booking onto an overlapping window should not
        // conflict with itself when its id is ignored.
        $conflict = $this->checker()->hasConflict(
            businessId: 1, staffId: 5, resourceId: null,
            start: \Illuminate\Support\Carbon::parse('2026-06-01 10:15:00', 'UTC'),
            end: \Illuminate\Support\Carbon::parse('2026-06-01 11:15:00', 'UTC'),
            ignoreBookingId: $self->id,
            existing: $existing,
        );

        $this->assertFalse($conflict);
    }
}
