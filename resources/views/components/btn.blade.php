@props(['variant' => 'primary', 'tag' => 'button', 'href' => null])

@php
$base = 'inline-flex items-center justify-center px-[18px] py-[11px] rounded-lg-token text-[13.5px] font-medium border border-transparent transition-opacity hover:opacity-90 focus:outline-none focus-visible:ring-2 focus-visible:ring-green/30';
$variants = [
    'primary' => 'bg-ink text-white',
    'success' => 'bg-green text-white',
    'accent' => 'bg-yellow text-ink font-semibold',
    'ghost' => 'bg-panel text-ink border-hair',
    'text' => 'bg-transparent text-green !p-0 !py-1 font-semibold',
];
$classes = $base . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

@if($tag === 'a' || $href)
  <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
  </a>
@else
  <button {{ $attributes->merge(['class' => $classes, 'type' => 'button']) }}>
    {{ $slot }}
  </button>
@endif
