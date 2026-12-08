@extends('layouts.klien')

@section('title', 'Katalog Komoditas & Kuota Pasokan Terikat B2B')

@php
    $user = auth()->user();
    $activeContractFirst = $activeContracts->first();
    $quotaPercent = $totalCommittedQuota > 0 ? min(100, ($usedQuota / $totalCommittedQuota) * 100) : 0;
    $creditAvailable = max(0, $creditLimit - $unpaidTotal);
    $creditPercent = $creditLimit > 0 ? ($creditAvailable / $creditLimit) * 100 : 0;
    $quotaBarWidth = max(0, min(100, $quotaPercent)) . '%';
    $topDays = (int) ($activeContractFirst?->top_days ?: ($isB2b ? 30 : 0));

    $commodities = ($rawProducts ?? collect())->map(function ($product) use ($activeContracts, $stockMap) {
        $availableStock = $stockMap[$product->id] ?? 0;
        $hasContract = $activeContracts->has($product->id);
        $contractItem = $activeContracts->get($product->id);
        $effectivePrice = $hasContract ? (float) $contractItem->fixed_price_per_kg : (float) $product->base_price;
        $moq = (float) ($product->minimum_order ?: 1);

        return [
            'key'                => (string) $product->id,
            'id'                 => $product->id,
            'sku'                => $product->sku ?? ('SKU-' . $product->id),
            'code'               => $product->sku ?? ('SKU-' . $product->id),
            'name'               => $product->name,
            'image_path'         => $product->image_path,
            'image_url'          => asset($product->image_path),
            'subtitle'           => $product->description ?: "Komoditas hortikultura unggulan Pasundan Grade {$product->grade}",
            'category'           => 'sayur-daun',
            'grade'              => $product->grade ?: 'Grade A',
            'packaging'          => "Krat Plastik Higienis 10 {$product->unit}",
            'price'              => $effectivePrice,
            'base_price'         => (float) $product->base_price,
            'has_contract'       => $hasContract,
            'price_note'         => $hasContract ? 'Harga Kontrak Terkunci' : 'Harga Pasar Reguler',
            'price_note_tone'    => $hasContract ? 'success' : 'default',
            'stock'              => $availableStock,
            'stock_label'        => 'Stok Bebas:',
            'availability'       => $availableStock > 0 ? 'Stok Tersedia' : 'Habis Terpesan',
            'availability_tone'  => $availableStock > 0 ? 'safe' : 'caution',
            'moq'                => $moq,
            'initial_qty'        => $moq,
            'step'               => 1,
            'crate_kg'           => 10,
            'pack_label'         => 'Keranjang',
            'cold_chain'         => '2-6°C Pre-Cooled',
            'critical'           => $availableStock < 50 && $availableStock > 0,
            'origin'             => 'Lembang',
            'specs'              => [
                [
                    'label' => 'Satuan',
                    'value' => strtoupper($product->unit ?? 'KG'),
                    'tone'  => 'default',
                ],
                [
                    'label' => 'Grade Mutu',
                    'value' => $product->grade ?: 'Grade A',
                    'tone'  => 'success',
                ],
                [
                    'label' => 'Stok Riil Panen',
                    'value' => number_format($availableStock, 0, ',', '.') . ' ' . $product->unit,
                    'tone'  => $availableStock > 0 ? 'success' : 'caution',
                ],
                [
                    'label' => 'Min Order',
                    'value' => number_format($moq, 0, ',', '.') . ' ' . $product->unit,
                    'tone'  => 'default',
                ],
            ],
        ];
    })->values()->all();
@endphp

@section('content')
    <div x-data="clientCatalog(@js($commodities))" class="flex flex-col gap-5 pb-28">
        {{-- ---------------------------------------------------------------- --}}
        {{-- Kop halaman + aksi ekspor / matrix --}}
        {{-- ---------------------------------------------------------------- --}}
        <section class="gpa-card flex flex-col gap-4 p-5 lg:flex-row lg:items-start lg:justify-between lg:gap-6 lg:p-6 ring-1 ring-line-hair shadow-sub">
            <div class="flex min-w-0 flex-col gap-2">
                <div class="flex flex-wrap items-center gap-2">
                    <span
                        class="rounded-full bg-accent px-2.5 py-1 ring-1 ring-inset ring-accent-edge gpa-micro-bold text-success-ink">
                        {{ $isB2b ? 'Kontrak B2B Mengikat' : 'Pembelian Reguler Harian' }}
                    </span>
                    <span class="gpa-meta-lg text-ink-quiet">No: {{ $activeContractFirst ? $activeContractFirst->contract_number : ($isB2b ? 'CTR-GPA-B2B' : 'REGULER-SPOT') }}</span>
                </div>

                <h1 class="gpa-section-title text-ink lg:text-[1.375rem] lg:leading-7">
                    Katalog Komoditas
                </h1>
            </div>
        </section>

        {{-- ---------------------------------------------------------------- --}}
        {{-- Ringkasan kuota, kredit, dan pengiriman --}}
        {{-- ---------------------------------------------------------------- --}}
        <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
            <article class="gpa-card flex flex-col justify-between gap-3 p-4 sm:gap-4 sm:p-5">
                <div class="flex flex-col gap-1">
                    <div class="flex items-start justify-between gap-2">
                        <h2 class="gpa-micro text-ink-body leading-tight">Kuota Panen</h2>
                        <x-gpa.icon name="gauge" class="h-4 w-4 shrink-0 text-success-deep" />
                    </div>
                    <p class="pt-1 text-3xl font-extrabold leading-none text-success-deep">
                        {{ number_format($quotaPercent, 0, ',', '.') }}%
                    </p>
                    <p class="gpa-meta text-ink-body">
                        {{ number_format($usedQuota, 0, ',', '.') }} / {{ number_format($totalCommittedQuota, 0, ',', '.') }} kg
                    </p>
                </div>
                <div class="flex flex-col gap-1.5 border-t border-line-soft/60 pt-2 sm:pt-3">
                    <div class="h-2 w-full overflow-hidden rounded-full bg-surface-pill" role="img"
                        aria-label="{{ number_format($quotaPercent, 1, ',', '') }} persen">
                        <div class="h-full rounded-full bg-success-deep"
                            style="width: {{ $quotaBarWidth }}"></div>
                    </div>
                    <p class="gpa-micro text-ink-quiet leading-tight">Reset tanggal 1</p>
                </div>
            </article>

            <article class="gpa-card flex flex-col justify-between gap-3 p-4 sm:gap-4 sm:p-5">
                <div class="flex flex-col gap-1">
                    <div class="flex items-start justify-between gap-2">
                        <h2 class="gpa-micro text-ink-body leading-tight">Sisa Kredit</h2>
                        <x-gpa.icon name="wallet" class="h-4 w-4 shrink-0 text-success-deep" />
                    </div>
                    <p class="pt-1 gpa-meta text-ink-body">
                        Sisa: <span class="font-bold text-ink">Rp {{ number_format($creditAvailable, 0, ',', '.') }}</span>
                    </p>
                    <p class="gpa-meta text-ink-body">
                        Total: <span class="font-bold text-ink">Rp {{ number_format($creditLimit, 0, ',', '.') }}</span>
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1.5 sm:gap-2 border-t border-line-soft/60 pt-2 sm:pt-3">
                    <p class="gpa-micro-bold text-success-deep leading-tight">{{ $creditAvailable > 0 ? 'Lancar' : 'Penuh' }}</p>
                    <p class="gpa-micro-bold text-ink-body leading-tight">{{ $isB2b ? 'TOP ' . $topDays . ' Hari' : 'H+0 Tunai/Transfer' }}</p>
                </div>
                <div class="flex flex-col gap-1.5">
                    <div class="h-2 w-full overflow-hidden rounded-full bg-surface-pill" role="progressbar"
                        aria-label="Sisa plafon kredit"
                        aria-valuemin="0"
                        aria-valuemax="100"
                        aria-valuenow="{{ number_format($creditPercent, 0, '.', '') }}">
                        <div class="h-full rounded-full {{ $creditAvailable > 0 ? 'bg-success-deep' : 'bg-warning-deep' }}"
                            style="width: {{ max(0, min(100, $creditPercent)) }}%"></div>
                    </div>
                    <p class="gpa-micro text-ink-quiet leading-tight">
                        Sisa {{ number_format($creditPercent, 0, ',', '.') }}%
                    </p>
                </div>
            </article>

            <article class="gpa-card flex flex-col justify-between gap-3 p-4 sm:gap-4 sm:p-5">
                <div class="flex flex-col gap-1">
                    <div class="flex items-start justify-between gap-2">
                        <h2 class="gpa-micro text-ink-body leading-tight">Pengiriman</h2>
                        <x-gpa.icon name="truck" class="h-4 w-4 shrink-0 text-success-deep" />
                    </div>
                    @if ($lastActiveOrder)
                        @php
                            $shipmentStatus = match ($lastActiveOrder->status) {
                                'MENUNGGU_PEMBAYARAN' => 'Belum Bayar',
                                'LUNAS' => 'Diproses',
                                'SIAP_KIRIM' => 'Siap Berangkat',
                                'DALAM_PENGIRIMAN' => 'Dalam Pengiriman',
                                default => 'Diproses',
                            };
                            $shipmentQuantity = (float) $lastActiveOrder->orderItems->sum('ordered_qty');
                            $shipmentEta = $lastActiveOrder->target_delivery_date
                                ? $lastActiveOrder->target_delivery_date->format('d M Y')
                                : 'Belum dijadwalkan';
                        @endphp
                        <p class="pt-1 text-sm font-bold leading-5 text-ink">{{ $shipmentStatus }} · {{ $lastActiveOrder->order_number }}</p>
                        <p class="gpa-meta text-ink-body">{{ $shipmentEta }} · {{ number_format($shipmentQuantity, 0, ',', '.') }} kg</p>
                        <p class="truncate gpa-meta text-ink-body" title="{{ $lastActiveOrder->delivery_address ?: $user->address }}">
                            {{ $lastActiveOrder->delivery_address ?: ($user->address ?: 'Gudang Utama Klien') }}
                        </p>
                    @else
                        <p class="pt-1 text-sm font-bold leading-5 text-ink">Belum ada pengiriman</p>
                        <p class="gpa-meta text-ink-body">Menunggu pesanan baru.</p>
                    @endif
                </div>
                <div class="border-t border-line-soft/60 pt-2 sm:pt-3">
                    @if ($lastActiveOrder)
                        <p class="gpa-micro text-ink-body">
                            Kendaraan: <span class="font-bold text-ink">{{ $lastActiveOrder->vehicle_plate_number ?: 'Truk Reefer GPA' }}</span>
                            @if (in_array($lastActiveOrder->status, ['SIAP_KIRIM', 'DALAM_PENGIRIMAN'], true))
                                <span class="text-success-deep">· Reefer 4°C</span>
                            @endif
                        </p>
                    @else
                        <p class="gpa-micro text-ink-quiet">Belum dijadwalkan</p>
                    @endif
                </div>
            </article>
        </section>

        <section class="gpa-card flex flex-col gap-3 px-4 py-3 sm:flex-row sm:items-center sm:gap-5 sm:px-5">
            <div class="flex shrink-0 items-center gap-2 text-brand-deep">
                <x-gpa.icon name="shield" class="h-4 w-4" />
                <h2 class="gpa-micro-bold leading-tight">Ketentuan</h2>
            </div>
            <div class="grid flex-1 gap-2 sm:grid-cols-3 sm:divide-x sm:divide-line-soft">
                <p class="gpa-meta text-ink-body sm:px-3 sm:first:pl-0">Pesan sebelum <strong class="text-ink">16:00</strong> untuk H+1</p>
                <p class="gpa-meta text-ink-body sm:px-3">Harga <strong class="text-ink">{{ $isB2b ? 'kontrak' : 'reguler' }}</strong></p>
                <p class="gpa-meta text-ink-body sm:px-3">Timbangan <strong class="text-ink">digital</strong></p>
            </div>
        </section>

        {{-- ---------------------------------------------------------------- --}}
        {{-- Filter kategori + sentra + pencarian --}}
        {{-- ---------------------------------------------------------------- --}}
        <section class="gpa-card flex flex-col gap-3 p-3 sm:p-4">
            <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                <button type="button" @click="category = 'all'"
                    :class="category === 'all'
                        ? 'border-ink bg-ink text-white'
                        : 'border-line-soft bg-surface-pill text-ink-body hover:border-line-soft hover:text-ink'"
                    class="inline-flex items-center gap-1 rounded-lg border px-2.5 py-1 sm:px-3 sm:py-1.5 gpa-meta text-xs sm:text-sm transition-colors">
                    <span>Semua</span>
                    <span class="rounded px-1 text-[10px] leading-3 gpa-micro"
                        :class="category === 'all' ? 'bg-accent text-success-ink' : 'bg-surface-disabled text-ink-body'"
                        x-text="{{ count($commodities) }}"></span>
                </button>
                <button type="button" @click="category = 'sayur-daun'"
                    :class="category === 'sayur-daun'
                        ? 'border-ink bg-ink text-white'
                        : 'border-line-soft bg-surface-pill text-ink-body hover:border-line-soft hover:text-ink'"
                    class="inline-flex items-center gap-1 rounded-lg border px-2.5 py-1 sm:px-3 sm:py-1.5 gpa-meta text-xs sm:text-sm transition-colors">
                    <span>Sayuran Segar</span>
                    <span class="rounded px-1 text-[10px] leading-3 gpa-micro"
                        :class="category === 'sayur-daun' ? 'bg-accent text-success-ink' : 'bg-surface-disabled text-ink-body'"
                        x-text="{{ count($commodities) }}"></span>
                </button>

                <button type="button" @click="availableOnly = ! availableOnly" :aria-pressed="availableOnly"
                    class="inline-flex items-center gap-1.5 rounded-lg border px-2.5 py-1 sm:px-3 sm:py-1.5 gpa-meta text-xs sm:text-sm transition-colors"
                    :class="availableOnly
                        ? 'border-ink bg-ink text-white'
                        : 'border-line-soft bg-surface-pill text-ink-body hover:border-line-soft hover:text-ink'">
                    <x-gpa.icon name="filter" class="h-3 w-3 sm:h-3.5 sm:w-3.5" />
                    Hanya Stok Tersedia
                </button>
            </div>

            <div class="flex flex-col gap-2 border-t border-line-hair pt-3 lg:flex-row lg:flex-wrap lg:items-center">
                <div class="grid grid-cols-2 gap-2 lg:flex lg:flex-wrap lg:gap-2 lg:flex-1">

                    <label class="sr-only" for="filter-urutkan">Urutkan komoditas</label>
                    <select id="filter-urutkan" x-model="sort" class="gpa-control text-xs sm:text-sm lg:max-w-[14rem]">
                        <option value="name-asc">Nama (A - Z)</option>
                        <option value="price-asc">Harga Terendah</option>
                        <option value="price-desc">Harga Tertinggi</option>
                        <option value="stock-desc">Stok Terbanyak</option>
                    </select>

                    <div class="relative col-span-2 lg:flex-1 lg:min-w-[200px]">
                        <x-gpa.icon name="search" class="pointer-events-none absolute left-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-ink-body" />
                        <label class="sr-only" for="filter-pencarian">Cari komoditas</label>
                        <input id="filter-pencarian" type="search" x-model.debounce.200ms="query"
                            placeholder="Cari komoditas..."
                            class="gpa-control pl-8 text-xs sm:text-sm">
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 lg:justify-end">
                    <p class="gpa-micro-bold text-ink-body">
                        <span class="text-ink" x-text="visibleCount()"></span>/{{ count($commodities) }} Komoditas
                    </p>
                    <button type="button" x-show="filtered()" @click="reset()"
                        class="inline-flex items-center gap-1 rounded-lg border border-line-hair bg-surface px-2.5 py-1 gpa-micro-bold text-ink-body transition-colors hover:border-brand hover:text-ink">
                        <x-gpa.icon name="refresh" class="h-3 w-3" />
                        Reset
                    </button>
                </div>
            </div>
        </section>

        {{-- ---------------------------------------------------------------- --}}
        {{-- Kartu komoditas --}}
        {{-- ---------------------------------------------------------------- --}}
        <section class="grid gap-2 sm:gap-3 md:gap-4 grid-cols-2 2xl:grid-cols-3">
            <template x-for="card in ordered()" :key="card.key">
                <article :id="`komoditas-${card.key}`"
                    class="gpa-card flex h-full flex-col overflow-hidden border border-line-hair shadow-sub transition-shadow duration-200 hover:shadow-card"
                    :class="card.critical ? 'bg-warning-cream/40' : ''">
                    <div class="relative h-32 overflow-hidden bg-surface-muted sm:h-44 lg:h-52">
                        <img :src="card.image_url" :alt="card.name"
                            class="h-full w-full object-cover"
                            loading="lazy"
                            x-on:error="$event.target.src = '{{ asset('gpaleaves.png') }}'">
                        <span class="absolute right-2 top-2 hidden rounded-full bg-brand px-2 py-0.5 gpa-micro-bold text-accent-deep sm:block"
                            x-text="card.grade"></span>
                    </div>

                    <div class="flex flex-1 flex-col gap-3 p-3 sm:p-4">
                        <div class="flex min-w-0 flex-col gap-1">
                            <p class="gpa-micro tracking-wide text-ink-quiet" x-text="card.code"></p>
                            <h3 class="text-sm font-bold leading-5 text-brand line-clamp-2 sm:text-base"
                                x-text="card.name"></h3>
                            <p class="hidden line-clamp-2 text-xs leading-5 text-ink-body sm:block"
                                x-text="card.subtitle"></p>
                        </div>

                        <dl class="hidden gap-1.5 pt-1 text-xs sm:flex sm:flex-col">
                            <div class="grid grid-cols-[1fr_auto] items-center gap-2">
                                <dt class="text-ink-body">Min. Pemesanan</dt>
                                <dd class="font-bold text-ink">
                                    <span x-text="card.moq"></span> kg
                                </dd>
                            </div>
                            <div class="grid grid-cols-[1fr_auto] items-center gap-2">
                                <dt class="text-ink-body">Status Stok</dt>
                                <dd class="flex items-center gap-1.5 font-bold" :class="toneClass(card.availability_tone)">
                                    <span class="h-2 w-2 rounded-full" :class="card.stock > 0 ? 'bg-success-deep' : 'bg-danger'"></span>
                                    <span x-text="card.stock > 0 ? 'Tersedia' : 'Habis'"></span>
                                </dd>
                            </div>
                        </dl>

                        <div class="mt-auto border-t border-line-hair pt-3">
                            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                                <p class="font-mono text-sm font-bold leading-5 text-brand sm:text-base"
                                    x-text="`Rp ${numberFormat(card.price)}/kg`"></p>
                                <button type="button" @click="setQuantity(card.key, card.moq); addToDraft(card.key)"
                                    :disabled="card.stock <= 0"
                                    class="inline-flex h-9 w-full items-center justify-center rounded-lg px-3 text-xs font-bold shadow-sub transition-colors sm:w-auto"
                                    :class="card.stock <= 0 ? 'cursor-not-allowed bg-surface-disabled text-ink-muted' : 'bg-accent text-ink hover:bg-accent-deep'">
                                    <span x-text="card.stock <= 0 ? 'Habis' : 'Pesan'"></span>
                                </button>
                            </div>

                            <div class="mt-2 hidden items-center justify-between gap-2 sm:flex">
                                <div class="flex items-center rounded-lg border border-line-strong bg-surface">
                                    <button type="button" @click="stepBy(card.key, -1)" aria-label="Kurangi volume"
                                        class="flex h-8 w-8 items-center justify-center text-ink hover:bg-surface-shell">-</button>
                                    <input type="number" :value="quantity(card.key)" :min="card.moq"
                                        @input="quantities[card.key] = $event.target.value"
                                        @change="setQuantity(card.key, $event.target.value)"
                                        :aria-label="`Volume ${card.name} dalam kilogram`"
                                        class="w-14 border-x border-line-faint px-1 py-1.5 text-center gpa-mono-xs outline-none">
                                    <button type="button" @click="stepBy(card.key, 1)" aria-label="Tambah volume"
                                        class="flex h-8 w-8 items-center justify-center text-ink hover:bg-surface-shell">+</button>
                                </div>
                                <p class="gpa-micro text-ink-body">
                                    Est. <span class="font-bold text-ink" x-text="money(estimatedTotal(card.key))"></span>
                                </p>
                            </div>
                        </div>
                    </div>
                </article>
            </template>

            <article x-show="visibleCount() === 0" x-cloak
                class="gpa-card col-span-full flex flex-col items-center gap-3 p-10 text-center">
                <x-gpa.icon name="search" class="h-6 w-6 text-ink-quiet" />
                <p class="gpa-section-title text-ink">Tidak ada komoditas yang cocok</p>
                <p class="max-w-md gpa-body text-ink-body">
                    Sesuaikan kata kunci pencarian, kategori, sentra panen, atau matikan filter
                    "Hanya Stok Tersedia".
                </p>
                <button type="button" @click="reset()"
                    class="mt-1 inline-flex items-center gap-2 rounded-lg border border-line-hair bg-surface-shell px-3.5 py-2 transition-colors hover:border-brand">
                    <x-gpa.icon name="refresh" class="h-3.5 w-3.5 text-ink" />
                    <span class="gpa-meta-lg text-ink">Reset Filter</span>
                </button>
            </article>
        </section>

        {{-- ---------------------------------------------------------------- --}}
        {{-- Program ad hoc tonase --}}
        {{-- ---------------------------------------------------------------- --}}
        <section class="gpa-card flex flex-col gap-4 bg-brand p-4 ring-1 ring-inset ring-accent-edge sm:p-5 lg:flex-row lg:items-center lg:justify-between">
            <div class="min-w-0">
                <p class="gpa-micro-bold uppercase tracking-wide text-accent">Pasokan Tambahan</p>
                <h2 class="mt-1 text-base font-bold leading-6 text-white sm:text-lg">
                    Butuh pasokan di luar kuota?
                </h2>
                <p class="mt-1 gpa-meta leading-5 text-white/75">
                    Mulai 5 ton · Prioritas panen &amp; pengiriman reefer · Respon 1×24 jam
                </p>
            </div>

            <button type="button" @click="openAdHocModal()"
                class="inline-flex h-10 shrink-0 items-center justify-center gap-2 rounded-lg bg-accent px-4 text-xs font-bold text-ink shadow-pop transition-colors hover:bg-accent-deep">
                <x-gpa.icon name="badge-check" class="h-4 w-4 text-brand-deep" />
                Ajukan Pasokan
            </button>
        </section>

        {{-- ---------------------------------------------------------------- --}}
        {{-- Modal Promosi Kemitraan Klien Kontrak B2B GPA --}}
        {{-- ---------------------------------------------------------------- --}}
        <div x-cloak x-show="adHocOpen"
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto p-3 sm:p-6 overscroll-contain"
            role="dialog" aria-modal="true"
            x-on:keydown.escape.window="closeAdHocModal()"
            x-effect="
                document.body.classList.toggle('overflow-hidden', adHocOpen);
                document.documentElement.classList.toggle('overflow-hidden', adHocOpen);
            ">

            {{-- Backdrop Gelap Berfokus Tinggi (Zero-Lag 60fps & scroll lock) --}}
            <div class="fixed inset-0 bg-black/80 transition-opacity"
                x-show="adHocOpen"
                x-transition:enter="ease-out duration-150"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-100"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @click="closeAdHocModal()"
                @wheel.prevent
                @touchmove.prevent></div>

            <div class="relative my-auto flex max-h-[92vh] w-full max-w-2xl transform-gpu flex-col rounded-2xl bg-surface p-5 sm:p-6 shadow-[0_25px_60px_-15px_rgba(0,0,0,0.85)] ring-1 ring-white/10 border border-line-board/80 overflow-hidden"
                x-show="adHocOpen"
                x-transition:enter="ease-out duration-150"
                x-transition:enter-start="opacity-0 scale-98"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="ease-in duration-100"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-98">

                {{-- Header Modal Promosi --}}
                <header class="flex shrink-0 items-start justify-between border-b border-line-hair pb-4">
                    <div class="flex flex-col gap-1.5">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-accent/20 px-2.5 py-0.5 text-[11px] font-bold text-brand-deep border border-accent/40">
                                <x-gpa.icon name="badge-check" class="h-3.5 w-3.5 text-accent-deep" />
                                PROMO KEMITRAAN EKSKLUSIF B2B
                            </span>
                            <span class="rounded bg-brand/10 px-2 py-0.5 font-mono text-[10px] font-semibold text-brand">
                                RESMI GPA
                            </span>
                        </div>
                        <h3 class="text-lg sm:text-xl font-extrabold text-ink leading-tight">
                            Tingkatkan Bisnis Anda Menjadi Klien Kontrak B2B GPA
                        </h3>
                        <p class="text-xs text-ink-body leading-relaxed max-w-xl">
                            Nikmati kepastian pasokan hasil panen segar, perlindungan harga terkunci, serta fleksibilitas arus kas dengan plafon kredit tempo (Term of Payment).
                        </p>
                    </div>
                    <button type="button" @click="closeAdHocModal()"
                        class="rounded-lg p-1.5 text-ink-quiet hover:bg-surface-disabled hover:text-ink transition-colors">
                        <x-gpa.icon name="x" class="h-5 w-5" />
                    </button>
                </header>

                {{-- Konten Promosi & Benefit (Scrollable) --}}
                <div class="mt-4 flex flex-1 flex-col gap-4 overflow-y-auto pr-1 gpa-scrollbar">

                    {{-- 4 Pilar Keuntungan Utama --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="rounded-xl border border-line-hair bg-surface-shell/40 p-3.5 flex flex-col gap-1.5 hover:border-accent transition-colors">
                            <div class="flex items-center gap-2">
                                <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-accent/30 text-brand-deep font-bold text-xs">
                                    <x-gpa.icon name="lock" class="h-4 w-4 text-brand-deep" />
                                </div>
                                <h4 class="font-sans text-xs font-bold text-ink">Harga Terkunci (Fixed Price)</h4>
                            </div>
                            <p class="text-[11px] leading-4 text-ink-body">
                                Bebas cemas dari inflasi dan lonjakan harga pasar saat cuaca buruk. Harga komoditas diikat kontrak tetap selama 3–12 bulan.
                            </p>
                        </div>

                        <div class="rounded-xl border border-line-hair bg-surface-shell/40 p-3.5 flex flex-col gap-1.5 hover:border-accent transition-colors">
                            <div class="flex items-center gap-2">
                                <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-accent/30 text-brand-deep font-bold text-xs">
                                    <x-gpa.icon name="wallet" class="h-4 w-4 text-brand-deep" />
                                </div>
                                <h4 class="font-sans text-xs font-bold text-ink">Plafon Kredit TOP 14–30 Hari</h4>
                            </div>
                            <p class="text-[11px] leading-4 text-ink-body">
                                Fasilitas belanja tempo tanpa DP di setiap order. Jaga likuiditas operasional hotel, resto, katering, atau industri Anda.
                            </p>
                        </div>

                        <div class="rounded-xl border border-line-hair bg-surface-shell/40 p-3.5 flex flex-col gap-1.5 hover:border-accent transition-colors">
                            <div class="flex items-center gap-2">
                                <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-accent/30 text-brand-deep font-bold text-xs">
                                    <x-gpa.icon name="leaf" class="h-4 w-4 text-brand-deep" />
                                </div>
                                <h4 class="font-sans text-xs font-bold text-ink">Prioritas Alokasi Grade Super</h4>
                            </div>
                            <p class="text-[11px] leading-4 text-ink-body">
                                Kuota komoditas diprioritaskan langsung dari greenhouse binaan GPA sebelum dilepas ke pasar reguler umum.
                            </p>
                        </div>

                        <div class="rounded-xl border border-line-hair bg-surface-shell/40 p-3.5 flex flex-col gap-1.5 hover:border-accent transition-colors">
                            <div class="flex items-center gap-2">
                                <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-accent/30 text-brand-deep font-bold text-xs">
                                    <x-gpa.icon name="truck" class="h-4 w-4 text-brand-deep" />
                                </div>
                                <h4 class="font-sans text-xs font-bold text-ink">Armada Chiller Berpendingin</h4>
                            </div>
                            <p class="text-[11px] leading-4 text-ink-body">
                                Pengiriman cold-chain 2–6°C terjadwal langsung ke gudang atau sentra produksi Anda dengan pantauan real-time.
                            </p>
                        </div>
                    </div>

                    {{-- Tabel Perbandingan Sederhana --}}
                    <div class="rounded-xl border border-line-hair bg-white p-3.5">
                        <h4 class="font-mono text-xs font-bold uppercase tracking-wider text-ink mb-2">
                            Perbandingan Fasilitas Pembelian
                        </h4>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-[11px]">
                                <thead>
                                    <tr class="border-b border-line-hair text-ink-quiet">
                                        <th class="pb-1.5 font-medium">Fitur Layanan</th>
                                        <th class="pb-1.5 font-medium">Klien Reguler</th>
                                        <th class="pb-1.5 font-bold text-success-deep">Mitra Klien Kontrak (PKS)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-line-hair/60 text-ink-body">
                                    <tr>
                                        <td class="py-1.5 font-medium text-ink">Penetapan Harga</td>
                                        <td class="py-1.5 text-ink-quiet">Fluktuatif Harian</td>
                                        <td class="py-1.5 font-bold text-success-deep">Terkunci &amp; Stabil</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1.5 font-medium text-ink">Metode Pembayaran</td>
                                        <td class="py-1.5 text-ink-quiet">Tunai / Transfer di Depan</td>
                                        <td class="py-1.5 font-bold text-success-deep">Tempo TOP 14 - 30 Hari</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1.5 font-medium text-ink">Jaminan Pasokan</td>
                                        <td class="py-1.5 text-ink-quiet">Tergantung Stok Sisa</td>
                                        <td class="py-1.5 font-bold text-success-deep">Cadangan Kuota Terjamin</td>
                                    </tr>
                                    <tr>
                                        <td class="py-1.5 font-medium text-ink">Layanan Khusus</td>
                                        <td class="py-1.5 text-ink-quiet">Customer Service Reguler</td>
                                        <td class="py-1.5 font-bold text-success-deep">Dedicated Key Account Executive</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Kotak Kontak & Tindak Lanjut --}}
                    <div class="rounded-xl border border-accent/40 bg-accent/10 p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex flex-col gap-0.5">
                            <span class="font-bold text-xs text-brand-deep">Siap Tingkatkan Status Kemitraan Anda?</span>
                            <p class="text-[11px] text-ink-body">
                                Konsultasikan volume kebutuhan komoditas dan tenor pembayaran bersama Account Executive kami.
                            </p>
                        </div>
                        <a href="https://wa.me/6281234567890?text=Halo%20Tim%20Key%20Account%20GPA%2C%20saya%20tertarik%20dengan%20Program%20Kemitraan%20Klien%20Kontrak%20B2B%20dan%20ingin%20berkonsultasi%20mengenai%20harga%20terkunci%20serta%20plafon%20kredit."
                            target="_blank"
                            class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-lg bg-emerald-700 px-3.5 py-2 text-xs font-bold text-white shadow hover:bg-emerald-800 transition-colors">
                            <x-gpa.icon name="phone" class="h-3.5 w-3.5" />
                            Chat WhatsApp AE
                        </a>
                    </div>
                </div>

                {{-- Footer Modal Action Buttons --}}
                <footer class="mt-4 flex flex-col-reverse sm:flex-row items-center justify-between gap-2.5 border-t border-line-hair pt-3.5">
                    <button type="button" @click="closeAdHocModal()"
                        class="w-full sm:w-auto rounded-lg border border-line-board bg-surface px-4 py-2 text-xs font-semibold text-ink-body hover:bg-surface-shell transition-colors">
                        Tutup &amp; Lanjut Belanja
                    </button>

                    <div class="flex w-full sm:w-auto items-center gap-2">
                        <a href="{{ route('klien.dashboard') }}"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-lg bg-brand px-4 py-2 text-xs font-bold text-white shadow-pop hover:bg-brand-deep transition-colors">
                            <x-gpa.icon name="file-text" class="h-3.5 w-3.5 text-accent" />
                            Ajukan PKS di Dasbor Klien
                        </a>
                    </div>
                </footer>
            </div>
        </div>



        {{-- ---------------------------------------------------------------- --}}
        {{-- Draft PO Mobile Floating Bar + Bottom Sheet / Desktop Sticky --}}
        {{-- ---------------------------------------------------------------- --}}
        <div x-show="draftCount() > 0" x-cloak x-data="{ mobileCartOpen: false }">
            {{-- Desktop sticky floating dock at bottom of viewport (dibatasi di dalam area konten utama agar tidak menabrak sidebar) --}}
            <div class="hidden lg:block fixed inset-x-0 bottom-6 z-40 mx-auto max-w-shell px-4 sm:px-6 lg:pl-[19.5rem] lg:pr-6 pointer-events-none">
                <section id="quick-reorder"
                    x-transition:enter="transition ease-out duration-300 transform"
                    x-transition:enter-start="opacity-0 translate-y-6 scale-98"
                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                    x-transition:leave="transition ease-in duration-200 transform"
                    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                    x-transition:leave-end="opacity-0 translate-y-6 scale-98"
                    class="pointer-events-auto flex flex-col gap-3 rounded-2xl border border-line-hair/80 bg-white/95 px-4 py-3 sm:px-5 sm:py-3.5 shadow-[0_20px_45px_-10px_rgba(20,58,0,0.25)] ring-1 ring-black/5 backdrop-blur-lg scroll-mt-24 lg:flex-row lg:items-center lg:justify-between transition-all duration-300">

                    <div class="flex shrink-0 items-center gap-3.5">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand text-accent shadow-sm">
                            <x-gpa.icon name="cart" class="h-5 w-5" />
                        </div>
                        <div class="flex flex-col min-w-fit">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-accent/30 px-2.5 py-0.5 text-[10px] font-bold text-brand uppercase tracking-wider">
                                    <span class="h-1.5 w-1.5 rounded-full bg-brand animate-pulse"></span>
                                    Draft PO Aktif · <span x-text="draftCount()"></span> Komoditas
                                </span>
                            </div>
                            <div class="flex items-baseline gap-2 mt-0.5 whitespace-nowrap">
                                <span class="font-sans text-xl font-extrabold text-ink leading-tight tabular-nums">
                                    <span x-text="draftWeight()"></span> kg
                                </span>
                                <span class="text-ink-quiet/50 text-xs font-semibold">·</span>
                                <span class="font-sans text-sm font-bold text-success-deep leading-tight tabular-nums">
                                    Total <span x-text="money(draftTotal())"></span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex min-w-0 flex-1 items-center gap-2 overflow-x-auto py-1 px-1 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                        <template x-for="line in draft" :key="`draft-${line.key}`">
                            <span
                                class="inline-flex shrink-0 items-center gap-2 rounded-full border border-line-hair bg-canvas px-3 py-1.5 text-xs text-ink shadow-xs transition-colors hover:border-line-strong hover:bg-white">
                                <span class="max-w-[140px] truncate font-medium text-ink sm:max-w-[180px]" x-text="line.name"></span>
                                <span class="rounded-full bg-accent/40 px-2 py-0.5 font-mono text-[10px] font-bold text-brand tabular-nums" x-text="`${line.qty} kg`"></span>
                                <button type="button" @click="removeFromDraft(line.key)" aria-label="Hapus dari draft"
                                    class="-mr-1 flex h-4 w-4 items-center justify-center rounded-full text-ink-quiet transition-colors hover:bg-danger/10 hover:text-danger">
                                    <x-gpa.icon name="x" class="h-3 w-3" />
                                </button>
                            </span>
                        </template>
                    </div>

                    <div class="flex shrink-0 items-center justify-end">
                        <a href="{{ route('klien.keranjang') }}"
                            class="group inline-flex w-full sm:w-auto items-center justify-center gap-2.5 rounded-xl bg-brand px-5 py-3 text-xs font-bold text-white shadow-md transition-all hover:bg-brand-hover hover:shadow-lg hover:-translate-y-0.5 active:translate-y-0">
                            <x-gpa.icon name="cart" class="h-4 w-4 text-accent transition-transform group-hover:scale-110" />
                            <span class="font-sans font-bold text-white">Lanjut ke Keranjang PO</span>
                            <x-gpa.icon name="arrow-right" class="h-3.5 w-3.5 text-white/70 transition-transform group-hover:translate-x-0.5" />
                        </a>
                    </div>
                </section>
            </div>

            {{-- Mobile floating bar + bottom sheet --}}
            <div class="lg:hidden pb-24">
                <div class="fixed inset-x-0 bottom-0 z-40 px-3 pb-[calc(env(safe-area-inset-bottom,0)+0.75rem)]"
                    x-show="!mobileCartOpen"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="translate-y-full opacity-0"
                    x-transition:enter-end="translate-y-0 opacity-100"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="translate-y-0 opacity-100"
                    x-transition:leave-end="translate-y-full opacity-0">
                    <button type="button" @click="mobileCartOpen = true"
                        class="mx-auto flex w-full max-w-md items-center justify-between gap-3 rounded-full border border-brand-strong/20 bg-brand-deep px-4 py-2.5 text-white shadow-pop">
                        <div class="flex items-center gap-2">
                            <x-gpa.icon name="cart" class="h-4 w-4" />
                            <span class="text-xs font-semibold">
                                <span x-text="draftCount()"></span> Item • <span x-text="draftWeight()"></span> kg • <span x-text="money(draftTotal())"></span>
                            </span>
                        </div>
                        <span class="flex items-center gap-1 text-xs font-bold">
                            Lihat Draft PO
                            <svg class="h-3 w-3" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M4.5 2.25L8.25 6L4.5 9.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                    </button>
                </div>

                <div x-show="mobileCartOpen" x-cloak class="fixed inset-0 z-50">
                    <div class="absolute inset-0 bg-black/60 transition-opacity duration-300"
                        x-show="mobileCartOpen"
                        x-transition:enter="ease-out duration-300"
                        x-transition:enter-start="opacity-0"
                        x-transition:enter-end="opacity-100"
                        x-transition:leave="ease-in duration-200"
                        x-transition:leave-start="opacity-100"
                        x-transition:leave-end="opacity-0"
                        @click="mobileCartOpen = false"></div>
                    <div class="absolute inset-x-0 bottom-0 flex max-h-[90vh] flex-col rounded-t-2xl bg-surface shadow-2xl will-change-transform"
                        x-show="mobileCartOpen"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="translate-y-full"
                        x-transition:enter-end="translate-y-0"
                        x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="translate-y-0"
                        x-transition:leave-end="translate-y-full">
                        <div class="flex items-center justify-between gap-3 border-b border-line-hair px-4 py-3">
                            <div class="flex items-center gap-2">
                                <x-gpa.icon name="cart" class="h-4 w-4 text-brand" />
                                <h3 class="gpa-section-title text-ink">Draft PO</h3>
                                <span class="rounded-full bg-accent/40 px-2 py-0.5 gpa-micro-bold text-brand">
                                    <span x-text="draftCount()"></span> Item
                                </span>
                            </div>
                            <button type="button" @click="mobileCartOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full hover:bg-surface-shell">
                                <x-gpa.icon name="x" class="h-4 w-4" />
                            </button>
                        </div>
                        <div class="flex-1 overflow-y-auto px-4 py-3">
                            <ul class="space-y-2">
                                <template x-for="line in draft" :key="line.key">
                                    <li class="rounded-lg border border-line-hair bg-white p-3">
                                        <div class="flex items-start justify-between gap-2">
                                            <p class="text-sm font-semibold text-ink" x-text="line.name"></p>
                                            <p class="text-sm font-bold text-success-deep" x-text="money(line.total)"></p>
                                        </div>
                                        <div class="mt-2 flex items-center justify-between gap-2">
                                            <div class="flex items-center gap-2">
                                                <span class="gpa-micro text-ink-body"><span x-text="line.qty"></span> kg</span>
                                            </div>
                                            <button type="button" @click="removeFromDraft(line.key); if(draftCount()===0) mobileCartOpen=false" class="gpa-micro-bold text-danger">Hapus</button>
                                        </div>
                                    </li>
                                </template>
                            </ul>
                        </div>
                        <div class="border-t border-line-hair px-4 py-3 pb-[calc(env(safe-area-inset-bottom,0)+0.75rem)]">
                            <div class="mb-2 flex items-center justify-between">
                                <span class="gpa-body text-ink-body">Total (<span x-text="draftWeight()"></span> kg)</span>
                                <span class="text-base font-extrabold text-success-deep" x-text="money(draftTotal())"></span>
                            </div>
                            <a href="{{ route('klien.keranjang') }}" @click="mobileCartOpen = false"
                                class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand px-4 py-2.5 text-sm font-bold text-white">
                                Lanjut ke Keranjang PO
                                <x-gpa.icon name="arrow-right" class="h-4 w-4" />
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
