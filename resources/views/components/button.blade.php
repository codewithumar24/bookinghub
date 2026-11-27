@props(['variant' => 'primary', 'href' => null, 'type' => 'button', 'size' => 'md'])
@php
  $base = 'inline-flex items-center justify-center gap-2 font-semibold rounded-lg transition focus-visible:outline-none disabled:opacity-50 disabled:pointer-events-none';
  $sizes = ['sm' => 'px-3 py-1.5 text-sm', 'md' => 'px-4 py-2.5 text-sm', 'lg' => 'px-6 py-3 text-base'];
  $variants = [
    'primary' => 'bg-iris text-white shadow-lift hover:bg-iris-deep hover:-translate-y-0.5',
    'ink'     => 'bg-ink text-paper hover:-translate-y-0.5 dark:bg-paper dark:text-ink',
    'accent'  => 'bg-pulse text-white shadow-lift hover:bg-pulse-deep',
    'ghost'   => 'text-ink hover:bg-ink/5 dark:text-paper dark:hover:bg-paper/10',
    'outline' => 'border border-ink/15 text-ink hover:bg-ink/5 dark:border-paper/20 dark:text-paper dark:hover:bg-paper/10',
  ];
  $classes = $base.' '.($sizes[$size] ?? $sizes['md']).' '.($variants[$variant] ?? $variants['primary']);
@endphp
@if ($href)
  <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
  <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
