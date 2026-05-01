@props(['variant' => 'neutral'])

@php
$base = 'inline-flex items-center gap-1.5 px-[11px] py-[5px] rounded-full text-xs font-medium';
$variants = [
    'success' => 'bg-green-light text-green',
    'warn' => 'bg-yellow-soft text-[#7a5b00]',
    'neutral' => 'bg-bg text-ink2 border border-hair',
];
$dotVariants = [
    'success' => 'bg-accent',
    'warn' => 'bg-yellow',
    'neutral' => 'bg-muted',
];
$classes = $base . ' ' . ($variants[$variant] ?? $variants['neutral']);
$dot = $dotVariants[$variant] ?? $dotVariants['neutral'];
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
  @if($variant === 'success')<span class="w-1.5 h-1.5 rounded-full {{ $dot }}"></span>@endif
  {{ $slot }}
</span>
