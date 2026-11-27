@extends('layouts.app')
@section('title', 'Booking confirmed — '.$business->name)

@section('content')
<canvas id="confetti" class="pointer-events-none fixed inset-0 z-50 h-full w-full"></canvas>

<section class="mx-auto max-w-xl px-5 py-16">
  <div class="text-center" data-aos="zoom-in">
    <div class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-iris text-white shadow-glow">
      <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
    </div>
    <h1 class="mt-5 font-display text-4xl font-semibold text-ink dark:text-paper">You're booked in!</h1>
    <p class="mt-2 text-ink-soft dark:text-paper/70">A confirmation is on its way to your inbox.</p>
  </div>

  {{-- Ticket stub --}}
  <div class="ticket-notch mt-8 overflow-hidden rounded-xl2 border-2 border-ink bg-paper-raised shadow-lift dark:border-paper/20 dark:bg-night-raised" data-aos="fade-up">
    <div class="flex items-center justify-between bg-ink px-5 py-3 text-paper dark:bg-paper dark:text-ink">
      <span class="font-display text-sm font-semibold">Booking confirmed</span>
      <span class="font-mono text-xs">{{ $booking->reference }}</span>
    </div>
    <div class="p-6">
      <p class="font-display text-xl font-semibold text-ink dark:text-paper">{{ $booking->service->name }}</p>
      <p class="text-sm text-ink-faint">{{ $business->name }}</p>
      <div class="my-5 border-t border-dashed border-ink/20 dark:border-paper/20"></div>
      <dl class="grid grid-cols-2 gap-y-4 text-sm">
        <div><dt class="text-ink-faint">Date</dt><dd class="font-medium text-ink dark:text-paper">{{ $booking->starts_at->timezone($business->timezone)->format('l, M j') }}</dd></div>
        <div><dt class="text-ink-faint">Time</dt><dd class="font-medium text-ink tabnum dark:text-paper">{{ $booking->starts_at->timezone($business->timezone)->format('g:i A') }}</dd></div>
        @if ($booking->staff)<div><dt class="text-ink-faint">With</dt><dd class="font-medium text-ink dark:text-paper">{{ $booking->staff->name }}</dd></div>@endif
        <div><dt class="text-ink-faint">Duration</dt><dd class="font-medium text-ink dark:text-paper">{{ $booking->service->duration_min }} min</dd></div>
      </dl>
    </div>
  </div>

  <div class="mt-6 flex flex-col gap-3 sm:flex-row">
    <button onclick="downloadIcs()" class="inline-flex flex-1 items-center justify-center gap-2 rounded-lg border border-ink/15 px-4 py-2.5 text-sm font-semibold text-ink transition hover:bg-ink/5 dark:border-paper/20 dark:text-paper dark:hover:bg-paper/10">
      <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 3v12m0 0l-4-4m4 4l4-4M4 17v2a2 2 0 002 2h12a2 2 0 002-2v-2"/></svg>
      Add to calendar
    </button>
    <x-button href="{{ route('business.page', $business) }}" variant="primary" class="flex-1">Back to {{ \Illuminate\Support\Str::limit($business->name, 20) }}</x-button>
  </div>

  @guest
    <p class="mt-6 text-center text-sm text-ink-faint">Want to manage your bookings and chat with the team? <a href="{{ route('register') }}" class="font-semibold text-iris hover:underline">Create a free account</a>.</p>
  @endguest
</section>
@endsection

@push('scripts')
<script>
  // Lightweight GSAP confetti burst
  window.addEventListener('load', () => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const canvas = document.getElementById('confetti');
    const ctx = canvas.getContext('2d');
    let W = canvas.width = innerWidth, H = canvas.height = innerHeight;
    const colors = ['#5b3df5', '#ff6b4a', '#8b74ff', '#14121c', '#3a1fb0'];
    const pieces = Array.from({ length: 140 }, () => ({
      x: W/2 + (Math.random()-0.5)*120, y: H/3, r: 4+Math.random()*6,
      c: colors[Math.floor(Math.random()*colors.length)],
      vx: (Math.random()-0.5)*14, vy: -6-Math.random()*10, rot: Math.random()*360, vr: (Math.random()-0.5)*20, life: 1,
    }));
    let frame = 0;
    (function loop() {
      ctx.clearRect(0,0,W,H); frame++;
      pieces.forEach(p => {
        p.vy += 0.32; p.x += p.vx; p.y += p.vy; p.rot += p.vr; p.life -= 0.006;
        ctx.save(); ctx.globalAlpha = Math.max(p.life,0); ctx.translate(p.x,p.y); ctx.rotate(p.rot*Math.PI/180);
        ctx.fillStyle = p.c; ctx.fillRect(-p.r/2,-p.r/2,p.r,p.r*0.6); ctx.restore();
      });
      if (frame < 220) requestAnimationFrame(loop); else ctx.clearRect(0,0,W,H);
    })();
    addEventListener('resize', () => { W = canvas.width = innerWidth; H = canvas.height = innerHeight; });
  });

  function pad(n){return String(n).padStart(2,'0')}
  function toIcsDate(d){return d.getUTCFullYear()+pad(d.getUTCMonth()+1)+pad(d.getUTCDate())+'T'+pad(d.getUTCHours())+pad(d.getUTCMinutes())+'00Z'}
  function downloadIcs() {
    const start = new Date('{{ $booking->starts_at->toIso8601String() }}');
    const end = new Date('{{ $booking->ends_at->toIso8601String() }}');
    const ics = [
      'BEGIN:VCALENDAR','VERSION:2.0','PRODID:-//BookingHub//EN','BEGIN:VEVENT',
      'UID:{{ $booking->reference }}@bookinghub',
      'DTSTAMP:'+toIcsDate(new Date()),
      'DTSTART:'+toIcsDate(start),'DTEND:'+toIcsDate(end),
      'SUMMARY:{{ addslashes($booking->service->name) }} @ {{ addslashes($business->name) }}',
      'DESCRIPTION:Booking reference {{ $booking->reference }}',
      'END:VEVENT','END:VCALENDAR'
    ].join('\r\n');
    const blob = new Blob([ics], { type: 'text/calendar' });
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob); a.download = '{{ $booking->reference }}.ics'; a.click();
  }
</script>
@endpush
