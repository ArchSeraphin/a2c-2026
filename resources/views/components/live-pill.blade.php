@props(['data', 'unit' => 'kWh', 'label' => 'Production en direct', 'caption' => 'Profil-type d\'une installation 6 kWc, journée ensoleillée de printemps.'])

<div
  x-data="livePill(@js($data))"
  x-init="start()"
  {{ $attributes->merge(['class' => 'bg-panel border border-hair rounded-xl-token p-5 min-w-[240px]']) }}
>
  <div class="flex items-center justify-between mb-2">
    <span class="text-[11px] uppercase tracking-[1.5px] font-medium text-muted">{{ $label }}</span>
    <span class="w-1.5 h-1.5 rounded-full bg-accent" style="box-shadow: 0 0 0 4px var(--green-light);"></span>
  </div>
  <div class="font-mono text-[26px] font-semibold text-green tracking-tight-1">
    <span x-text="current.toFixed(2)">0,00</span>
    <span class="text-sm text-ink2 font-normal">{{ $unit }}</span>
  </div>
  <svg viewBox="0 0 200 30" class="w-full h-7 mt-1">
    <path :d="path" fill="none" stroke="var(--green)" stroke-width="1.5" />
  </svg>
  <p class="text-[11px] text-muted mt-2 leading-snug">{{ $caption }}</p>
</div>
