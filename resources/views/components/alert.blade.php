@props([
  'type' => null,
  'message' => null,
])

@php($class = match ($type) {
  'success' => 'text-amber-50 bg-amber-500',
  'caution' => 'text-yellow-50 bg-yellow-400',
  'warning' => 'text-red-50 bg-red-400',
  default => 'text-orange-50 bg-orange-500',
})

<div {{ $attributes->merge(['class' => "px-2 py-1 {$class}"]) }}>
  {!! $message ?? $slot !!}
</div>
