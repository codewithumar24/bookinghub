@props(['color' => 'ink'])
@php
  $map = [
    'ink' => 'bg-ink/10 text-ink dark:bg-paper/10 dark:text-paper',
    'iris' => 'bg-iris-wash text-iris-deep dark:bg-iris/15 dark:text-iris-soft',
    'green' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300',
    'amber' => 'bg-amber-100 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300',
    'red' => 'bg-red-100 text-red-700 dark:bg-red-500/15 dark:text-red-300',
    'pulse' => 'bg-pulse/10 text-pulse-deep dark:bg-pulse/15 dark:text-pulse',
  ];
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold '.($map[$color] ?? $map['ink'])]) }}>{{ $slot }}</span>
