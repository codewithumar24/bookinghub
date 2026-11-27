<footer class="mt-24 border-t border-ink/10 bg-paper dark:border-paper/10 dark:bg-night">
  <div class="mx-auto max-w-7xl px-5 py-14">
    <div class="grid gap-10 md:grid-cols-4">
      <div class="md:col-span-1">
        <div class="flex items-center gap-2.5">
          <span class="grid h-9 w-9 place-items-center rounded-lg bg-ink text-paper dark:bg-paper dark:text-ink"><span class="font-display text-lg font-bold">B</span></span>
          <span class="font-display text-xl font-semibold text-ink dark:text-paper">BookingHub</span>
        </div>
        <p class="mt-4 max-w-xs text-sm leading-relaxed text-ink-faint">The booking platform for local businesses. Publish a page, take bookings, cut no-shows.</p>
      </div>
      <div>
        <h4 class="font-display text-sm font-semibold text-ink dark:text-paper">Product</h4>
        <ul class="mt-4 space-y-2.5 text-sm text-ink-faint">
          <li><a href="{{ route('pricing') }}" class="hover:text-ink dark:hover:text-paper">Pricing</a></li>
          <li><a href="{{ route('marketplace') }}" class="hover:text-ink dark:hover:text-paper">Marketplace</a></li>
          <li><a href="{{ route('register') }}?intent=business" class="hover:text-ink dark:hover:text-paper">For businesses</a></li>
        </ul>
      </div>
      <div>
        <h4 class="font-display text-sm font-semibold text-ink dark:text-paper">Company</h4>
        <ul class="mt-4 space-y-2.5 text-sm text-ink-faint">
          <li><a href="{{ route('terms') }}" class="hover:text-ink dark:hover:text-paper">Terms</a></li>
          <li><a href="{{ route('privacy') }}" class="hover:text-ink dark:hover:text-paper">Privacy</a></li>
        </ul>
      </div>
      <div>
        <h4 class="font-display text-sm font-semibold text-ink dark:text-paper">Get the app running</h4>
        <p class="mt-4 text-sm text-ink-faint">This is a self-hosted product. See the README for setup, queues, Reverb, and the scheduler.</p>
      </div>
    </div>
    <div class="mt-12 flex flex-col items-center justify-between gap-3 border-t border-ink/10 pt-6 text-sm text-ink-faint sm:flex-row dark:border-paper/10">
      <p>&copy; {{ date('Y') }} BookingHub. Built with Laravel.</p>
      <p class="font-mono text-xs">your time, confirmed.</p>
    </div>
  </div>
</footer>
