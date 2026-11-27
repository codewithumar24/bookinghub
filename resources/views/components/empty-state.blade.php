@props(['title' => 'Nothing here yet', 'icon' => null])
<div class="flex flex-col items-center justify-center rounded-xl2 border border-dashed border-ink/15 px-6 py-14 text-center dark:border-paper/15">
  <div class="grid h-12 w-12 place-items-center rounded-full bg-iris-wash text-iris dark:bg-iris/15">
    {!! $icon ?? '<svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>' !!}
  </div>
  <h3 class="mt-4 font-display text-lg font-semibold text-ink dark:text-paper">{{ $title }}</h3>
  <p class="mt-1 max-w-sm text-sm text-ink-faint">{{ $slot }}</p>
</div>
