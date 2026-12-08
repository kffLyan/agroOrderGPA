@props([
    'percent',
    'caption',
])

@php
    $safePercent = max(0, min(100, (float) $percent));
    $percentLabel = rtrim(rtrim(number_format($safePercent, 1, ',', '.'), '0'), ',') . '%';
@endphp

<div class="flex flex-col gap-1.5">
    <div class="flex items-center justify-between gap-2 text-[11px] leading-4 text-ink-body">
        <span class="min-w-0">{{ $caption }}</span>
        <span class="shrink-0 font-semibold tabular-nums text-ink">{{ $percentLabel }}</span>
    </div>
    <div class="h-1.5 w-full overflow-hidden rounded-full bg-surface-track" role="progressbar"
        aria-label="{{ $caption }}" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ round($safePercent, 1) }}">
        <div class="h-full rounded-full bg-success-deep" style="width: {{ $safePercent }}%"></div>
    </div>
</div>
