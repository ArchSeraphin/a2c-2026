@props(['label', 'value', 'sub' => null])

<div {{ $attributes->merge(['class' => 'p-5 border border-hair rounded-xl-token bg-panel']) }}>
  <div class="text-[11px] uppercase tracking-[1px] text-muted">{{ $label }}</div>
  <div class="font-mono text-[28px] font-semibold text-green mt-1 tracking-tight-1">{{ $value }}</div>
  @if($sub)
    <div class="text-[11.5px] text-muted mt-1">{{ $sub }}</div>
  @endif
</div>
