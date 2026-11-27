@props(['label' => null, 'name', 'type' => 'text', 'value' => null, 'required' => false, 'hint' => null])
<label class="block">
  @if ($label)<span class="mb-1.5 block text-sm font-medium text-ink dark:text-paper">{{ $label }}@if($required)<span class="text-pulse"> *</span>@endif</span>@endif
  <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}" @if($required) required @endif
         {{ $attributes->merge(['class' => 'w-full rounded-lg border-ink/15 bg-paper-raised px-3.5 py-2.5 text-sm text-ink shadow-sm transition focus:border-iris focus:ring-2 focus:ring-iris/20 dark:border-paper/15 dark:bg-night dark:text-paper']) }}>
  @if ($hint)<span class="mt-1 block text-xs text-ink-faint">{{ $hint }}</span>@endif
  @error($name)<span class="mt-1 block text-xs font-medium text-pulse-deep">{{ $message }}</span>@enderror
</label>
