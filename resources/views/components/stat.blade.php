@props(['label', 'value', 'hint' => null, 'icon' => null])
<div class="rounded-xl2 border border-ink/10 bg-paper-raised p-5 dark:border-paper/10 dark:bg-night-raised">
  <div class="flex items-center justify-between">
    <span class="text-xs font-semibold uppercase tracking-wide text-ink-faint">{{ $label }}</span>
    @if ($icon)<span class="text-iris">{!! $icon !!}</span>@endif
  </div>
  <p class="mt-2 font-display text-3xl font-semibold tabnum text-ink dark:text-paper">{{ $value }}</p>
  @if ($hint)<p class="mt-1 text-xs text-ink-faint">{{ $hint }}</p>@endif
</div>
