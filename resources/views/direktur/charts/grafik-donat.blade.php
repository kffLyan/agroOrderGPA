@php
    $donutCircumference = 2 * pi() * 40;
    $donutOffset = 0;
    $channelTotalTons = array_sum(array_map(static fn ($channel) => (float) ($channel['data']['ton'] ?? 0), $channelCards));
@endphp

<article class="gpa-panel flex min-w-0 flex-col gap-4 p-4 sm:p-5" aria-labelledby="channel-donut-title">
    <header>
        <h2 id="channel-donut-title" class="gpa-section-title text-ink">Komposisi Saluran Penjualan</h2>
        <p class="mt-1 gpa-note text-ink-subtle">Proporsi volume tiap saluran</p>
    </header>

    <div class="flex flex-1 flex-wrap items-center justify-center gap-4">
        <div class="relative h-36 w-36 shrink-0" role="img"
            aria-label="Grafik donat komposisi saluran penjualan, total {{ number_format($channelTotalTons, 2, ',', '.') }} ton">
            <svg class="h-full w-full -rotate-90" viewBox="0 0 100 100" aria-hidden="true">
                <circle cx="50" cy="50" r="40" fill="none" stroke="currentColor" stroke-width="12"
                    class="text-surface-track" />
                @foreach ($channelCards as $channel)
                    @php
                        $share = min(100, max(0, (float) ($channel['data']['share'] ?? 0)));
                        $segmentLength = $donutCircumference * $share / 100;
                    @endphp
                    @if ($segmentLength > 0)
                        <circle cx="50" cy="50" r="40" fill="none" stroke="{{ $channel['color'] }}" stroke-width="12"
                            stroke-dasharray="{{ number_format($segmentLength, 3, '.', '') }} {{ number_format($donutCircumference - $segmentLength, 3, '.', '') }}"
                            stroke-dashoffset="{{ number_format(-$donutOffset, 3, '.', '') }}" />
                    @endif
                    @php
                        $donutOffset += $segmentLength;
                    @endphp
                @endforeach
            </svg>
            <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                <span class="text-lg font-bold leading-6 text-ink">{{ number_format($channelTotalTons, 2, ',', '.') }}</span>
                <span class="gpa-micro text-ink-subtle">ton total</span>
            </div>
        </div>

        <ul class="min-w-[150px] flex-1 space-y-2">
            @foreach ($channelCards as $channel)
                <li class="flex items-center justify-between gap-3 text-xs">
                    <span class="flex min-w-0 items-center gap-2">
                        <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background-color: {{ $channel['color'] }}"
                            aria-hidden="true"></span>
                        <span class="truncate text-ink-body">{{ $channel['label'] }}</span>
                    </span>
                    <span class="shrink-0 font-semibold text-ink">{{ number_format($channel['data']['share'], 0) }}%</span>
                </li>
            @endforeach
        </ul>
    </div>
</article>
