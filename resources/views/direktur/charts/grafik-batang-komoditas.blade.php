@php
    $topProductMax = max(array_column($topProductsData ?? [], 'ton') ?: [0]);
    $topProductChartTicks = [100, 75, 50, 25, 0];
@endphp

<div class="gpa-panel flex min-h-[280px] min-w-0 flex-col gap-4 p-4 sm:p-6">
    <header class="pb-3">
        <h2 class="gpa-section-title text-ink">5 Komoditas Utama</h2>
    </header>

    <div class="flex min-h-0 flex-1 flex-col">
        <div class="flex min-h-0 min-w-0 flex-1 gap-2 pb-2">
            <div class="flex min-w-0 flex-1 flex-col">
                <div class="relative min-h-[180px] min-w-0 w-full flex-1" role="group"
                    aria-label="Grafik batang volume lima komoditas utama">
                    @foreach ($topProductChartTicks as $tick)
                        <div class="absolute inset-x-0 border-t border-line-board/60" style="top: {{ 100 - $tick }}%"
                            aria-hidden="true"></div>
                    @endforeach

                    @if ($topProductsData ?? [])
                        <div class="absolute inset-0 flex items-stretch gap-2">
                            @foreach ($topProductsData as $product)
                                <div class="relative min-w-0 flex-1"
                                    title="{{ $product['name'] }}: {{ number_format($product['ton'], 2, ',', '.') }} ton">
                                    <div class="absolute inset-x-0 bottom-0 mx-auto max-w-10 rounded-t {{ $product['color'] }}"
                                        style="height: {{ $topProductMax > 0 ? ($product['ton'] / $topProductMax) * 100 : 0 }}%"
                                        role="img"
                                        aria-label="{{ $product['name'] }}: {{ number_format($product['ton'], 2, ',', '.') }} ton">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="absolute inset-0 flex items-center justify-center text-xs text-ink-body">
                            Belum ada data komoditas.
                        </p>
                    @endif
                </div>

                @if ($topProductsData ?? [])
                    <div class="flex h-6 shrink-0 items-end gap-2">
                        @foreach ($topProductsData as $product)
                            <span class="min-w-0 flex-1 truncate text-center gpa-micro text-ink-subtle"
                                title="{{ $product['name'] }}">{{ $product['name'] }}</span>
                        @endforeach
                    </div>
                @endif
            </div>

            @if ($topProductsData ?? [])
                <div class="flex w-10 shrink-0 flex-col">
                    <div class="relative min-h-0 flex-1">
                        @foreach ($topProductChartTicks as $tick)
                            @php
                                $tickValue = $topProductMax * $tick / 100;
                            @endphp
                            <span class="absolute right-0 -translate-y-1/2 gpa-micro text-ink-subtle"
                                style="top: {{ 100 - $tick }}%">
                                {{ number_format($tickValue, 1, ',', '.') }}
                            </span>
                        @endforeach
                    </div>
                    <div class="h-6 shrink-0"></div>
                </div>
            @endif
        </div>
    </div>
</div>
