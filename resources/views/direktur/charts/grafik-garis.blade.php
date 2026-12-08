@php
    $weeklyChartCeiling = max(
        1,
        max(array_column($weeklyTrends ?? [], 'revenue') ?: [0]),
        max(array_column($weeklyTrends ?? [], 'target') ?: [0]),
    ) * 1.2;
    $weeklyChartCoordinates = [];
    $weeklyTargetPoints = [];

    foreach ($weeklyTrends ?? [] as $index => $week) {
        $x = (($index + 0.5) / count($weeklyTrends)) * 1000;
        $revenueShare = min(100, max(0, ($week['revenue'] / $weeklyChartCeiling) * 100));
        $revenueY = 100 - $revenueShare;
        $targetY = 100 - min(100, max(0, ($week['target'] / $weeklyChartCeiling) * 100));
        $weeklyChartCoordinates[] = ['x' => $x, 'y' => $revenueY, 'share' => $revenueShare];
        $weeklyTargetPoints[] = number_format($x, 2, '.', '') . ',' . number_format($targetY, 2, '.', '');
    }

    $weeklyRevenuePath = '';
    foreach ($weeklyChartCoordinates as $index => $point) {
        if ($index === 0) {
            $weeklyRevenuePath = 'M ' . number_format($point['x'], 2, '.', '') . ' ' . number_format($point['y'], 2, '.', '');
            continue;
        }

        $previous = $weeklyChartCoordinates[$index - 1];
        $beforePrevious = $weeklyChartCoordinates[$index - 2] ?? $previous;
        $next = $weeklyChartCoordinates[$index + 1] ?? $point;
        $controlOneX = $previous['x'] + (($point['x'] - $beforePrevious['x']) / 6);
        $controlOneY = $previous['y'] + (($point['y'] - $beforePrevious['y']) / 6);
        $controlTwoX = $point['x'] - (($next['x'] - $previous['x']) / 6);
        $controlTwoY = $point['y'] - (($next['y'] - $previous['y']) / 6);
        $weeklyRevenuePath .= ' C ' . number_format($controlOneX, 2, '.', '') . ' ' . number_format($controlOneY, 2, '.', '')
            . ', ' . number_format($controlTwoX, 2, '.', '') . ' ' . number_format($controlTwoY, 2, '.', '')
            . ', ' . number_format($point['x'], 2, '.', '') . ' ' . number_format($point['y'], 2, '.', '');
    }

    $weeklyRevenueAreaPath = $weeklyChartCoordinates
        ? $weeklyRevenuePath . ' L ' . number_format(end($weeklyChartCoordinates)['x'], 2, '.', '') . ' 100 L '
        . number_format($weeklyChartCoordinates[0]['x'], 2, '.', '') . ' 100 Z'
        : '';
    $weeklyChartTicks = [100, 75, 50, 25, 0];
    $weeklyRevenueColor = '#15803D';
    $weeklyTargetColor = '#B45309';
    $weeklyChartTickLabel = static function (float $value): string {
        if ($value >= 1000000000) {
            return number_format($value / 1000000000, 1, ',', '.') . ' M';
        }
        if ($value >= 1000000) {
            return number_format($value / 1000000, 0, ',', '.') . ' jt';
        }

        return number_format($value / 1000, 0, ',', '.') . ' rb';
    };
@endphp

<div class="gpa-panel flex min-w-0 flex-col gap-5 p-4 sm:p-6">
    <header class="flex flex-wrap items-start justify-between gap-4 pb-4">
        <div class="min-w-0">
            <h2 class="gpa-section-title text-ink">Omzet dan Target Mingguan</h2>
            <p class="mt-1 gpa-note text-ink-subtle">Tren 5 pekan terakhir</p>
        </div>
        <ul class="flex flex-wrap items-center gap-3 pt-1">
            <li class="flex items-center gap-1.5">
                <span class="h-0.5 w-4 shrink-0" style="background-color: {{ $weeklyRevenueColor }}" aria-hidden="true"></span>
                <span class="gpa-note text-ink">Omzet</span>
            </li>
            <li class="flex items-center gap-1.5">
                <span class="h-0.5 w-4 shrink-0 border-t-2 border-dashed" style="border-color: {{ $weeklyTargetColor }}"
                    aria-hidden="true"></span>
                <span class="gpa-note text-ink">Target</span>
            </li>
        </ul>
    </header>

    <div class="flex min-w-0 gap-3 sm:gap-5">
        <div class="relative min-w-0 w-full flex-1">
            <div class="relative h-52 sm:h-60" role="group"
                aria-label="Grafik garis omzet dan target untuk lima pekan terakhir">
                @foreach ($weeklyChartTicks as $tick)
                    <div class="absolute inset-x-0 border-t border-line-board/60" style="top: {{ 100 - $tick }}%"
                        aria-hidden="true"></div>
                @endforeach

                @if ($weeklyTrends ?? [])
                    <svg class="absolute inset-0 h-full w-full" viewBox="0 0 1000 100" preserveAspectRatio="none"
                        aria-hidden="true">
                        <defs>
                            <linearGradient id="director-weekly-area" x1="0" x2="0" y1="0" y2="1">
                                <stop offset="0%" stop-color="{{ $weeklyRevenueColor }}" stop-opacity="0.24" />
                                <stop offset="100%" stop-color="{{ $weeklyRevenueColor }}" stop-opacity="0.01" />
                            </linearGradient>
                        </defs>
                        <polyline points="{{ implode(' ', $weeklyTargetPoints) }}" fill="none"
                            stroke="{{ $weeklyTargetColor }}" stroke-width="2" stroke-dasharray="7 6"
                            vector-effect="non-scaling-stroke" />
                        <path d="{{ $weeklyRevenueAreaPath }}" fill="url(#director-weekly-area)" />
                        <path d="{{ $weeklyRevenuePath }}" fill="none" stroke="{{ $weeklyRevenueColor }}"
                            stroke-width="2.5" vector-effect="non-scaling-stroke" />
                    </svg>
                @else
                    <p class="absolute inset-0 flex items-center justify-center text-xs text-ink-body">
                        Belum ada riwayat omzet mingguan.
                    </p>
                @endif

                @foreach ($weeklyTrends ?? [] as $index => $week)
                    @php
                        $pointX = (($index + 0.5) / count($weeklyTrends)) * 100;
                        $chartShare = $weeklyChartCoordinates[$index]['share'];
                    @endphp
                    <div class="group absolute inset-y-0 z-10 -translate-x-1/2"
                        style="left: {{ number_format($pointX, 2, '.', '') }}%">
                        <span class="pointer-events-none absolute bottom-0 left-1/2 w-px -translate-x-1/2 opacity-0 transition-opacity group-hover:opacity-100"
                            style="height: {{ number_format($chartShare, 2, '.', '') }}%; background-color: {{ $weeklyRevenueColor }}"></span>
                        <span class="absolute left-1/2 h-5 w-5 -translate-x-1/2 -translate-y-1/2"
                            style="top: {{ number_format(100 - $chartShare, 2, '.', '') }}%">
                            <span class="absolute left-1/2 top-1/2 h-3 w-3 -translate-x-1/2 -translate-y-1/2 rounded-full border-2 border-white shadow-sm"
                                style="background-color: {{ $weeklyRevenueColor }}"></span>
                            <span class="pointer-events-none absolute bottom-full left-1/2 mb-2 hidden -translate-x-1/2 whitespace-nowrap rounded-lg bg-ink px-2.5 py-1.5 text-left text-white shadow-lg group-hover:block">
                                <span class="block gpa-micro">{{ $week['week'] }}</span>
                                <span class="block gpa-note font-semibold">Omzet Rp {{ number_format($week['revenue'], 0, ',', '.') }}</span>
                                <span class="block gpa-micro">Target Rp {{ number_format($week['target'], 0, ',', '.') }}</span>
                            </span>
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="mt-3 flex">
                @foreach ($weeklyTrends ?? [] as $week)
                    <div class="min-w-0 flex-1 text-center">
                        <p class="gpa-micro uppercase tracking-wider text-ink-subtle">{{ $week['week'] }}</p>
                        <p class="mt-1 truncate gpa-micro text-ink"
                            title="Omzet Rp {{ number_format($week['revenue'], 0, ',', '.') }} · Target Rp {{ number_format($week['target'], 0, ',', '.') }}">
                            {{ number_format($week['pct'], 0) }}% target
                        </p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="relative h-52 w-12 shrink-0 sm:h-60">
            @foreach ($weeklyChartTicks as $tick)
                @php
                    $tickValue = $weeklyChartCeiling * $tick / 100;
                @endphp
                <span class="absolute right-0 -translate-y-1/2 gpa-micro text-ink-subtle"
                    style="top: {{ 100 - $tick }}%">
                    {{ $tick === 0 ? '0' : $weeklyChartTickLabel($tickValue) }}
                </span>
            @endforeach
        </div>
    </div>
</div>
