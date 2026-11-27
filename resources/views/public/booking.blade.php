@extends('layouts.app')
@section('title', 'Book '.$service->name.' — '.$business->name)

@section('content')
@php $brand = $business->brandColor(); @endphp

<section class="mx-auto max-w-4xl px-5 py-10">
  <a href="{{ route('business.page', $business) }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-ink-faint hover:text-ink dark:hover:text-paper">
    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M19 12H5m6 6-6-6 6-6"/></svg>
    {{ $business->name }}
  </a>

  <div x-data="bookingFlow()" x-init="init()" class="mt-4">
    {{-- Header --}}
    <div class="ticket-notch flex flex-wrap items-center justify-between gap-3 rounded-xl2 border-2 border-ink bg-paper-raised p-5 dark:border-paper/20 dark:bg-night-raised">
      <div>
        <h1 class="font-display text-2xl font-semibold text-ink dark:text-paper">{{ $service->name }}</h1>
        <p class="mt-1 text-sm text-ink-faint">{{ $service->duration_min }} min · {{ $service->priceFormatted() }}</p>
      </div>
      <div class="flex items-center gap-2">
        @foreach (['Date','Time','Details'] as $i => $label)
          <div class="flex items-center gap-2">
            <span :class="step > {{ $i+1 }} ? 'bg-iris text-white' : (step === {{ $i+1 }} ? 'bg-ink text-paper dark:bg-paper dark:text-ink' : 'bg-ink/10 text-ink-faint dark:bg-paper/10')"
                  class="grid h-7 w-7 place-items-center rounded-full text-xs font-bold transition">{{ $i+1 }}</span>
            <span class="hidden text-xs font-medium text-ink-soft sm:inline dark:text-paper/70">{{ $label }}</span>
            @if (!$loop->last)<span class="h-px w-4 bg-ink/15 dark:bg-paper/15"></span>@endif
          </div>
        @endforeach
      </div>
    </div>

    <form method="POST" action="{{ route('booking.store', ['business' => $business, 'service' => $service]) }}" @submit="submitting = true" class="mt-6">
      @csrf
      <input type="hidden" name="start_utc" :value="selectedSlot?.start_utc">
      <input type="hidden" name="staff_id" :value="selectedSlot?.staff_id ?? staffId">

      {{-- ═══ STEP 1: DATE ═══ --}}
      <div x-show="step === 1" x-transition>
        @if ($service->staff->isNotEmpty())
          <div class="mb-5">
            <label class="mb-2 block text-sm font-semibold text-ink dark:text-paper">Choose your specialist</label>
            <div class="flex flex-wrap gap-2">
              <button type="button" @click="setStaff('')" :class="staffId === '' ? 'border-iris bg-iris-wash text-iris-deep dark:bg-iris/15' : 'border-ink/15 dark:border-paper/15'"
                      class="rounded-lg border px-3 py-2 text-sm font-medium text-ink dark:text-paper">Anyone available</button>
              @foreach ($service->staff as $member)
                <button type="button" @click="setStaff('{{ $member->id }}')" :class="staffId === '{{ $member->id }}' ? 'border-iris bg-iris-wash text-iris-deep dark:bg-iris/15' : 'border-ink/15 dark:border-paper/15'"
                        class="inline-flex items-center gap-2 rounded-lg border px-3 py-2 text-sm font-medium text-ink dark:text-paper">
                  <img src="{{ $member->avatarUrl() }}" class="h-5 w-5 rounded-full" alt="">{{ $member->name }}
                </button>
              @endforeach
            </div>
          </div>
        @endif

        <x-card>
          {{-- Mini calendar --}}
          <div class="flex items-center justify-between">
            <button type="button" @click="prevMonth()" class="grid h-8 w-8 place-items-center rounded-lg hover:bg-ink/5 dark:hover:bg-paper/10"><svg class="h-4 w-4 text-ink dark:text-paper" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M15 6l-6 6 6 6"/></svg></button>
            <span class="font-display text-lg font-semibold text-ink dark:text-paper" x-text="monthLabel"></span>
            <button type="button" @click="nextMonth()" class="grid h-8 w-8 place-items-center rounded-lg hover:bg-ink/5 dark:hover:bg-paper/10"><svg class="h-4 w-4 text-ink dark:text-paper" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 6l6 6-6 6"/></svg></button>
          </div>
          <div class="mt-4 grid grid-cols-7 gap-1 text-center">
            <template x-for="d in ['S','M','T','W','T','F','S']"><span class="py-1 text-xs font-semibold text-ink-faint" x-text="d"></span></template>
            <template x-for="cell in calendar" :key="cell.key">
              <div>
                <button type="button" x-show="cell.date" :disabled="cell.past"
                        @click="pickDate(cell.iso)"
                        :class="cell.iso === selectedDate ? 'bg-iris text-white font-semibold' : (cell.past ? 'text-ink/25 dark:text-paper/20 cursor-not-allowed' : 'text-ink hover:bg-iris-wash dark:text-paper dark:hover:bg-iris/15')"
                        class="grid aspect-square w-full place-items-center rounded-lg text-sm transition" x-text="cell.day"></button>
                <span x-show="!cell.date"></span>
              </div>
            </template>
          </div>
        </x-card>

        {{-- Slots --}}
        <div class="mt-5" x-show="selectedDate">
          <p class="mb-3 text-sm font-semibold text-ink dark:text-paper" x-text="'Available times · ' + prettyDate"></p>
          <div x-show="loadingSlots" class="flex items-center gap-2 text-sm text-ink-faint">
            <svg class="h-4 w-4 animate-spin text-iris" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/></svg>
            Finding open slots…
          </div>
          <div x-show="!loadingSlots && slots.length === 0" class="rounded-lg border border-dashed border-ink/15 px-4 py-6 text-center text-sm text-ink-faint dark:border-paper/15">No openings this day. Try another date.</div>
          <div class="grid grid-cols-3 gap-2 sm:grid-cols-4 md:grid-cols-6">
            <template x-for="(slot, i) in slots" :key="slot.start_utc">
              <button type="button" @click="pickSlot(slot)" :style="`animation-delay:${i*30}ms`"
                      class="animate-slot-in rounded-lg border border-ink/15 bg-paper-raised py-2.5 text-center font-mono text-sm font-medium text-ink transition hover:border-iris hover:bg-iris hover:text-white dark:border-paper/15 dark:bg-night dark:text-paper"
                      x-text="slot.time"></button>
            </template>
          </div>
        </div>
      </div>

      {{-- ═══ STEP 2: confirm slot (auto-advances, shows summary) ═══ --}}
      <div x-show="step === 2" x-transition x-cloak>
        <x-card>
          <p class="text-sm font-semibold uppercase tracking-wide text-ink-faint">You're booking</p>
          <div class="mt-3 flex items-center gap-4">
            <div class="grid h-14 w-14 place-items-center rounded-xl bg-iris-wash text-iris dark:bg-iris/15"><svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/></svg></div>
            <div>
              <p class="font-display text-xl font-semibold text-ink dark:text-paper" x-text="prettyDate"></p>
              <p class="text-ink-soft dark:text-paper/70"><span class="font-mono font-semibold" x-text="selectedSlot?.time"></span> · {{ $service->duration_min }} min</p>
            </div>
          </div>
          <button type="button" @click="step = 1" class="mt-4 text-sm font-medium text-iris hover:underline">Change time</button>
        </x-card>
        <x-button type="button" @click="step = 3" variant="primary" size="lg" class="mt-5 w-full">Continue to details</x-button>
      </div>

      {{-- ═══ STEP 3: DETAILS ═══ --}}
      <div x-show="step === 3" x-transition x-cloak class="space-y-5">
        @guest
          <div class="grid gap-4 sm:grid-cols-2">
            <x-input label="Your name" name="guest_name" required />
            <x-input label="Email" name="guest_email" type="email" required hint="Your confirmation & reminders go here" />
          </div>
          <x-input label="Phone (for SMS reminders)" name="guest_phone" type="tel" />
        @endguest
        @auth
          <x-card><p class="text-sm text-ink-soft dark:text-paper/70">Booking as <span class="font-semibold text-ink dark:text-paper">{{ auth()->user()->name }}</span> ({{ auth()->user()->email }})</p></x-card>
        @endauth

        <label class="block">
          <span class="mb-1.5 block text-sm font-medium text-ink dark:text-paper">Anything we should know? <span class="text-ink-faint">(optional)</span></span>
          <textarea name="notes" rows="3" class="w-full rounded-lg border-ink/15 bg-paper-raised px-3.5 py-2.5 text-sm text-ink focus:border-iris focus:ring-2 focus:ring-iris/20 dark:border-paper/15 dark:bg-night dark:text-paper"></textarea>
        </label>

        @error('slot')<p class="rounded-lg bg-pulse/10 px-4 py-3 text-sm font-medium text-pulse-deep">{{ $message }}</p>@enderror

        <div class="ticket-notch rounded-xl2 border-2 border-ink bg-ink p-5 text-paper dark:border-paper/20 dark:bg-night-raised" style="--notch:#f6f4ef">
          <div class="flex items-center justify-between text-sm">
            <span class="text-paper/70">Total due</span>
            <span class="font-display text-2xl font-semibold">{{ $service->priceFormatted() }}</span>
          </div>
        </div>

        <div class="flex gap-3">
          <x-button type="button" @click="step = 2" variant="outline" size="lg">Back</x-button>
          <x-button type="submit" variant="accent" size="lg" class="flex-1" x-bind:disabled="submitting">
            <span x-show="!submitting">Confirm booking</span>
            <span x-show="submitting" x-cloak>Confirming…</span>
          </x-button>
        </div>
        <p class="text-center text-xs text-ink-faint">You'll get an instant confirmation with a calendar invite.</p>
      </div>
    </form>
  </div>
</section>
@endsection

@push('scripts')
<script>
  function bookingFlow() {
    return {
      step: 1, staffId: '', selectedDate: null, selectedSlot: null,
      slots: [], loadingSlots: false, submitting: false,
      view: new Date(),
      slotsUrl: '{{ route('booking.slots', ['business' => $business, 'service' => $service]) }}',

      init() { this.view.setDate(1); },
      get monthLabel() { return this.view.toLocaleDateString(undefined, { month: 'long', year: 'numeric' }); },
      get prettyDate() {
        if (!this.selectedDate) return '';
        return new Date(this.selectedDate + 'T00:00:00').toLocaleDateString(undefined, { weekday: 'long', month: 'long', day: 'numeric' });
      },
      get calendar() {
        const y = this.view.getFullYear(), m = this.view.getMonth();
        const first = new Date(y, m, 1).getDay();
        const days = new Date(y, m + 1, 0).getDate();
        const today = new Date(); today.setHours(0,0,0,0);
        const cells = [];
        for (let i = 0; i < first; i++) cells.push({ key: 'e'+i, date: false });
        for (let d = 1; d <= days; d++) {
          const date = new Date(y, m, d);
          const iso = `${y}-${String(m+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
          cells.push({ key: iso, date: true, day: d, iso, past: date < today });
        }
        return cells;
      },
      prevMonth() { this.view = new Date(this.view.getFullYear(), this.view.getMonth() - 1, 1); },
      nextMonth() { this.view = new Date(this.view.getFullYear(), this.view.getMonth() + 1, 1); },
      setStaff(id) { this.staffId = id; if (this.selectedDate) this.fetchSlots(); },
      pickDate(iso) { this.selectedDate = iso; this.selectedSlot = null; this.fetchSlots(); },
      async fetchSlots() {
        this.loadingSlots = true; this.slots = [];
        try {
          const url = new URL(this.slotsUrl, window.location.origin);
          url.searchParams.set('date', this.selectedDate);
          if (this.staffId) url.searchParams.set('staff_id', this.staffId);
          const r = await fetch(url, { headers: { 'Accept': 'application/json' } });
          const d = await r.json();
          this.slots = d.slots || [];
        } catch (e) { this.slots = []; }
        this.loadingSlots = false;
      },
      pickSlot(slot) { this.selectedSlot = slot; this.step = 2; window.scrollTo({ top: 0, behavior: 'smooth' }); },
    };
  }
</script>
@endpush
