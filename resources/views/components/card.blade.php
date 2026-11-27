@props(['padded' => true])
<div {{ $attributes->merge(['class' => 'rounded-xl2 border border-ink/10 bg-paper-raised shadow-lift dark:border-paper/10 dark:bg-night-raised '.($padded ? 'p-6' : '')]) }}>
  {{ $slot }}
</div>
