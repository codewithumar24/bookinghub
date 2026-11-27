@props(['rating' => 0, 'count' => null])
<span class="inline-flex items-center gap-1">
  <span class="inline-flex">
    @for ($i = 1; $i <= 5; $i++)
      <svg class="h-4 w-4 {{ $i <= round($rating) ? 'text-pulse' : 'text-ink/15 dark:text-paper/20' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 15l-5.2 2.7 1-5.8L1.5 7.7l5.9-.9L10 1.5z"/></svg>
    @endfor
  </span>
  <span class="text-sm font-semibold tabnum text-ink dark:text-paper">{{ number_format($rating, 1) }}</span>
  @if (!is_null($count))<span class="text-xs text-ink-faint">({{ $count }})</span>@endif
</span>
