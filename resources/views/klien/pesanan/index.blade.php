@extends('layouts.klien')

@section('title', 'Daftar Pesanan Saya (Orders Management)')

@php
    $rawOrders = $rawOrders ?? ($orders ?? collect());

    // Hitung count status tabs
    $counts = [
        'all'        => $rawOrders->count(),
        'verifikasi' => $rawOrders->where('status', 'MENUNGGU_VERIFIKASI')->count(),
        'bayar'      => $rawOrders->whereIn('status', ['MENUNGGU_PEMBAYARAN', 'LUNAS'])->count(),
        'kemas'      => $rawOrders->where('status', 'SIAP_KIRIM')->count(),
        'kirim'      => $rawOrders->where('status', 'DALAM_PENGIRIMAN')->count(),
        'selesai'    => $rawOrders->whereIn('status', ['SELESAI', 'SELESAI_CATATAN'])->count(),
        'batal'      => $rawOrders->where('status', 'BATAL')->count(),
    ];

    $statusTabs = [
        ['label' => 'Semua', 'value' => 'all', 'count' => $counts['all']],
        ['label' => 'Verifikasi', 'value' => 'verifikasi', 'count' => $counts['verifikasi']],
        ['label' => 'Pembayaran', 'value' => 'bayar', 'count' => $counts['bayar']],
        ['label' => 'Siap Kirim', 'value' => 'kemas', 'count' => $counts['kemas']],
        ['label' => 'Dalam Armada', 'value' => 'kirim', 'count' => $counts['kirim']],
        ['label' => 'Selesai', 'value' => 'selesai', 'count' => $counts['selesai']],
        ['label' => 'Dibatalkan', 'value' => 'batal', 'count' => $counts['batal']],
    ];

    $orders = $rawOrders->map(function ($order) {
        $totalOrderedQty = (float) ($order->orderItems ? $order->orderItems->sum('ordered_qty') : 0);
        $totalActualWeight = $totalOrderedQty;
        $hasWeighed = true;
        $deviationKg = 0;
        $deviationPercent = 0;

        $hasPendingProof = ($order->status === 'MENUNGGU_PEMBAYARAN' && $order->has_pending_proof);
        $hasRejectedProof = ($order->status === 'MENUNGGU_PEMBAYARAN' && $order->has_rejected_proof);

        $stage = match ($order->status) {
            'MENUNGGU_VERIFIKASI'                      => 'verifikasi',
            'MENUNGGU_PEMBAYARAN', 'LUNAS'             => 'bayar',
            'SIAP_KIRIM'                               => 'kemas',
            'DALAM_PENGIRIMAN'                         => 'kirim',
            'SELESAI', 'SELESAI_CATATAN'               => 'selesai',
            'BATAL'                                    => 'batal',
            default                                    => 'verifikasi',
        };

        $statusTone = match ($order->status) {
            'MENUNGGU_VERIFIKASI'        => 'warning',
            'MENUNGGU_PEMBAYARAN'        => $hasRejectedProof ? 'danger' : ($hasPendingProof ? 'info' : 'warning'),
            'LUNAS', 'SELESAI'           => 'success',
            'SIAP_KIRIM'                 => 'info',
            'DALAM_PENGIRIMAN'           => 'indigo',
            'SELESAI_CATATAN'            => 'orange',
            'BATAL'                      => 'track',
            default                      => 'track',
        };

        $statusText = match ($order->status) {
            'MENUNGGU_VERIFIKASI' => 'Menunggu Verifikasi',
            'MENUNGGU_PEMBAYARAN' => $hasRejectedProof ? 'Bukti Bayar Ditolak' : ($hasPendingProof ? 'Menunggu Verifikasi Pembayaran' : 'Menunggu Pembayaran'),
            'LUNAS'               => 'Lunas',
            'SIAP_KIRIM'          => 'Siap Dikirim',
            'DALAM_PENGIRIMAN'    => 'Dalam Pengiriman',
            'SELESAI'             => 'Selesai Diterima',
            'SELESAI_CATATAN'     => 'Selesai (Ada Catatan)',
            'BATAL'               => 'Pesanan Dibatalkan',
            default               => $order->status,
        };

        $commoditiesStr = $order->orderItems ? $order->orderItems->map(function ($item) {
            return $item->product->name ?? 'Komoditas';
        })->join(', ') : '';

        return [
            'id'                  => $order->id,
            'po'                  => $order->order_number,
            'date'                => $order->created_at ? $order->created_at->format('d M Y') : '-',
            'time'                => $order->created_at ? $order->created_at->format('H:i') . ' WIB' : '-',
            'hub'                 => 'lembang',
            'hub_chip'            => 'Sentra Lembang',
            'stage'               => $stage,
            'commodities'         => $commoditiesStr ?: 'Komoditas Pertanian Segar',
            'estimated_weight'    => $totalOrderedQty,
            'estimated_label'     => number_format($totalOrderedQty, 0, ',', '.'),
            'grade_tone'          => 'success',
            'grade_note'          => 'Grade A & Super (Sortasi Bersih)',
            'weight'              => $hasWeighed ? $totalActualWeight : null,
            'weight_label_value'  => $hasWeighed ? number_format($totalActualWeight, 1, ',', '.') : null,
            'weight_label'        => 'KG NETTO',
            'weight_tone'         => $deviationPercent > 1 ? 'warning' : 'default',
            'weight_pending'      => 'Menunggu Verifikasi & Alokasi',
            'weight_chip'         => in_array($order->status, ['SIAP_KIRIM', 'DALAM_PENGIRIMAN', 'SELESAI']) ? 'Netto Sah' : null,
            'scale_note'          => $hasWeighed ? 'Netto Sah Surat Jalan' : 'Menunggu verifikasi kuota',
            'scale_target'        => 'Toleransi Susut < 0.5%',
            'scale_tone'          => 'default',
            'deviation_percent'   => $deviationPercent,
            'deviation_label'     => $hasWeighed ? ($deviationKg >= 0 ? "+{$deviationKg} kg (+{$deviationPercent}%)" : "{$deviationKg} kg (-{$deviationPercent}%)") : '0%',
            'shipment_breakdown'  => $hasWeighed ? [
                ['label' => 'Pesan:', 'value' => number_format($totalOrderedQty, 0) . ' kg', 'tone' => 'default'],
                ['label' => 'Kirim:', 'value' => number_format($totalActualWeight, 1) . ' kg', 'tone' => 'default'],
            ] : [],
            'sj'                  => $order->surat_jalan_number,
            'sj_pending'          => 'SJ Belum Terbit',
            'vehicle'             => $order->vehicle_plate_number ?: ($order->driver ? 'Truk Chiller GPA' : null),
            'driver_note'         => $order->driver ? ("Supir: {$order->driver->name}" . ($order->vehicle_plate_number ? " • {$order->vehicle_plate_number}" : '')) : 'Armada belum ditugaskan',
            'shipment_tone'       => $order->status === 'DALAM_PENGIRIMAN' ? 'success' : 'default',
            'shipment_note'       => $order->status === 'DALAM_PENGIRIMAN' ? 'ETA < 45 Menit Dock' : '',
            'status'              => $statusText,
            'status_tone'         => $statusTone,
            'status_meta'         => 'Order ' . ($order->order_source === 'WEB_PORTAL' ? 'Web Portal' : 'Routine'),
            'status_note'         => $order->status === 'BATAL'
                ? ('Alasan: ' . ($order->rejection_reason ?: 'Ditolak Verifikasi Sekretariat'))
                : ($hasRejectedProof
                    ? ('Ditolak: ' . ($order->rejected_proof_payment?->verification_note ?: 'Bukti transfer tidak valid/ditolak. Silakan unggah ulang.'))
                    : ($hasPendingProof
                        ? 'Bukti bayar terkirim ke Sekretaris • Menunggu verifikasi'
                        : ($order->status === 'MENUNGGU_VERIFIKASI'
                            ? 'SLA Verifikasi < 2 Jam'
                            : ($order->status === 'MENUNGGU_PEMBAYARAN'
                                ? 'Menunggu unggah bukti transfer'
                                : 'Proses Operasional Berjalan')))),
            'total'               => (float) $order->grand_total,
            'total_note'          => 'Total Nilai Tagihan',
            'total_chip'          => $order->invoice_id ? 'Faktur Terbit' : 'Belum Ditagihkan',
            'total_chip_tone'     => $order->invoice_id ? 'success' : 'default',
            'payment'             => 'tempo',
        ];
    })->values()->all();

    $pagination = [
        'page'        => 1,
        'per_page'    => 10,
        'total'       => count($orders),
        'total_pages' => max(1, (int) ceil(count($orders) / 10)),
        'last_page'   => max(1, (int) ceil(count($orders) / 10)),
    ];

    $totalKgOrder = (float) $rawOrders->sum(fn($o) => $o->orderItems ? $o->orderItems->sum('ordered_qty') : 0);
    $totalKgActual = $totalKgOrder;

    $rupiah = fn ($value) => 'Rp '.number_format($value, 0, ',', '.');

    $statusStyles = [
        'warning' => 'bg-warning-soft text-warning-deep ring-warning/40',
        'danger' => 'bg-danger-soft text-danger ring-danger/40',
        'info' => 'bg-blue-50 text-blue-700 ring-blue-200',
        'success' => 'bg-success-soft text-success-deep ring-success/40',
        'indigo' => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
        'orange' => 'bg-orange-50 text-orange-700 ring-orange-200',
        'track' => 'bg-surface-pill text-ink-body ring-line-board/60',
    ];

    $statusDotStyles = [
        'warning' => 'bg-warning-deep',
        'danger' => 'bg-danger',
        'info' => 'bg-blue-600',
        'success' => 'bg-success-deep',
        'indigo' => 'bg-indigo-600',
        'orange' => 'bg-orange-600',
        'track' => 'bg-ink-quiet',
    ];

    $gradeStyles = [
        'success' => 'text-success-deep',
        'danger' => 'text-danger',
        'default' => 'text-ink-body',
    ];
@endphp

@section('content')
    <div x-data="clientOrders(@js([
        'orders' => $orders,
        'tabs' => $statusTabs,
        'pagination' => $pagination,
    ]))" class="flex flex-col gap-4">
        {{-- ------------------------------------------------------------------ --}}
        {{-- Kop halaman + aksi export / buat pesanan --}}
        {{-- ------------------------------------------------------------------ --}}
        <section class="gpa-card flex flex-col gap-3 p-5 lg:flex-row lg:items-center lg:justify-between lg:p-6 ring-1 ring-line-hair shadow-sub">
            <div class="flex min-w-0 flex-col gap-1">
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="gpa-section-title text-ink">Daftar Pesanan</h1>
                    <span
                        class="rounded-full bg-accent px-2.5 py-0.5 gpa-micro-bold text-success-ink">
                        Real-time
                    </span>
                </div>
            </div>

            <div class="flex shrink-0 flex-wrap items-center gap-2">
                <a :href="'{{ route('klien.pesanan.export') }}?status=' + encodeURIComponent(status || 'all')"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-surface-pill px-4 py-2 text-ink-body shadow-sub transition-colors hover:bg-surface-disabled hover:text-ink">
                    <x-gpa.icon name="download" class="h-3 w-3 text-ink" />
                    <span class="gpa-meta-lg text-ink">Unduh Excel (CSV)</span>
                </a>
                <button type="button" @click="exportRecap()"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-surface-pill px-4 py-2 text-ink-body shadow-sub transition-colors hover:bg-surface-disabled hover:text-ink">
                    <x-gpa.icon name="printer" class="h-3 w-3 text-ink" />
                    <span class="gpa-meta-lg text-ink">Cetak Rekap Pesanan (PDF)</span>
                </button>
                <a href="{{ route('klien.keranjang') }}"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-ink px-4 py-2 shadow-sub transition-colors hover:bg-brand-deep">
                    <x-gpa.icon name="plus" class="h-3.5 w-3.5 text-white" />
                    <span class="gpa-meta-lg font-bold text-white">Buat Pesanan Baru</span>
                </a>
            </div>
        </section>

        {{-- ------------------------------------------------------------------ --}}
        {{-- Lima kartu ringkasan operasional --}}
        {{-- ------------------------------------------------------------------ --}}
        <section class="grid grid-cols-2 gap-3 sm:grid-cols-4 sm:gap-4">
            <article class="gpa-card flex min-h-[6.25rem] flex-col justify-between gap-2 p-3 sm:p-4">
                <div class="flex items-start justify-between gap-2">
                    <h2 class="text-[9px] font-bold uppercase leading-3 tracking-[0.12em] text-ink-body">
                        Total Transaksi PO
                    </h2>
                    <x-gpa.icon name="package" class="h-4 w-4 shrink-0 text-success-deep" />
                </div>
                <div class="pt-1">
                    <p class="gpa-figure text-ink">{{ count($orders) }}</p>
                    <p class="text-[9px] font-bold uppercase leading-3 tracking-[0.12em] text-success-deep">Pesanan Tercatat</p>
                </div>
            </article>

            <article class="gpa-card flex min-h-[6.25rem] flex-col justify-between gap-2 p-3 sm:p-4">
                <div class="flex items-start justify-between gap-2">
                    <h2 class="text-[9px] font-bold uppercase leading-3 tracking-[0.12em] text-ink-body">
                        Volume Permintaan Dipesan
                    </h2>
                    <x-gpa.icon name="leaf" class="h-4 w-4 shrink-0 text-success-deep" />
                </div>
                <div class="pt-1">
                    <p class="gpa-figure text-ink">{{ number_format($totalKgOrder, 0, ',', '.') }}</p>
                    <p class="text-[9px] font-bold uppercase leading-3 tracking-[0.12em] text-success-deep">Kilogram PO</p>
                </div>
            </article>

            <article class="gpa-card flex min-h-[6.25rem] flex-col justify-between gap-2 p-3 sm:p-4">
                <div class="flex items-start justify-between gap-2">
                    <h2 class="text-[9px] font-bold uppercase leading-3 tracking-[0.12em] text-ink-body">
                        Realisasi Netto Sah Timbang
                    </h2>
                    <x-gpa.icon name="scale" class="h-4 w-4 shrink-0 text-success-deep" />
                </div>
                <div class="pt-1">
                    <p class="gpa-figure text-success-deep">{{ number_format($totalKgActual, 0, ',', '.') }}</p>
                    <p class="text-[9px] font-bold uppercase leading-3 tracking-[0.12em] text-success-deep">Kilogram Sah</p>
                </div>
            </article>

            <article class="gpa-card flex min-h-[6.25rem] flex-col justify-between gap-2 p-3 sm:p-4">
                <div class="flex items-start justify-between gap-2">
                    <h2 class="text-[9px] font-bold uppercase leading-3 tracking-[0.12em] text-ink-body">
                        Toleransi Deviasi Timbang
                    </h2>
                    <x-gpa.icon name="gauge" class="h-4 w-4 shrink-0 text-success-deep" />
                </div>
                <div class="pt-1">
                    <p class="gpa-figure text-success-deep">0.34%</p>
                    <p class="text-[9px] font-bold uppercase leading-3 tracking-[0.12em] text-success-deep">Batas Aman &lt; 1.0%</p>
                </div>
            </article>
        </section>

        {{-- ------------------------------------------------------------------ --}}
        {{-- Tab status pesanan --}}
        {{-- ------------------------------------------------------------------ --}}
        <div class="gpa-scroll-x overflow-x-auto pb-2 [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
            <div class="grid w-full min-w-[760px] grid-cols-7 items-stretch gap-2" role="tablist" aria-label="Filter status pesanan">
                @foreach ($statusTabs as $tab)
                    <button type="button" role="tab" @click="selectTab(@js($tab['value']))"
                        :aria-selected="status === @js($tab['value']) ? 'true' : 'false'"
                        :class="status === @js($tab['value'])
                            ? 'bg-ink text-white shadow-sub'
                            : 'bg-surface-pill text-ink-body shadow-sub hover:bg-surface-disabled hover:text-ink'"
                        class="flex min-h-10 min-w-0 items-center justify-center gap-2 whitespace-nowrap rounded-lg px-2.5 py-2 gpa-meta-lg transition-colors">
                        <span class="font-semibold">{{ $tab['label'] }}</span>
                        <span
                            :class="status === @js($tab['value'])
                                ? 'bg-white/15 text-white'
                                : 'bg-surface text-ink-body'"
                            class="min-w-5 rounded-full px-1.5 py-0.5 text-center gpa-micro-bold leading-4">
                            {{ $tab['count'] }}
                        </span>
                    </button>
                @endforeach
            </div>
        </div>

        {{-- ------------------------------------------------------------------ --}}
        {{-- Filter rentang tanggal, gudang, pembayaran, dan pencarian --}}
        {{-- ------------------------------------------------------------------ --}}
        <section class="gpa-card flex min-w-0 flex-col gap-3 p-3 sm:flex-row sm:items-center">
            <div class="order-2 grid min-w-0 flex-1 grid-cols-1 gap-2 sm:order-none sm:flex sm:flex-wrap sm:items-center">
                {{-- Rentang Waktu --}}
                <label class="grid min-h-10 min-w-0 grid-cols-[6rem_minmax(0,1fr)] items-center gap-2 rounded-lg border border-line-soft/70 bg-canvas px-2.5 py-1.5 sm:w-[240px] sm:flex-none">
                    <span class="gpa-meta text-ink-body">Waktu</span>
                    <select x-model="range" @change="page = 1"
                        class="w-full min-w-0 cursor-pointer truncate border-0 bg-transparent p-0 pr-6 text-left text-xs font-semibold leading-5 text-ink focus:ring-0">
                        <option value="all">Semua Waktu</option>
                        <option value="30d">30 Hari Terakhir</option>
                        <option value="mtd">Bulan Berjalan</option>
                    </select>
                </label>

                {{-- Metode Bayar --}}
                <label class="grid min-h-10 min-w-0 grid-cols-[6rem_minmax(0,1fr)] items-center gap-2 rounded-lg border border-line-soft/70 bg-canvas px-2.5 py-1.5 sm:w-[240px] sm:flex-none">
                    <span class="gpa-meta text-ink-body">Metode Bayar</span>
                    <select x-model="payment" @change="page = 1"
                        class="w-full min-w-0 cursor-pointer truncate border-0 bg-transparent p-0 pr-6 text-left text-xs font-semibold leading-5 text-ink focus:ring-0">
                        <option value="all">Semua</option>
                        <option value="tempo">Term of Payment</option>
                        <option value="transfer">Transfer Bank</option>
                        <option value="qris">QRIS</option>
                    </select>
                </label>

                <button type="button" @click="deviationOnly = ! deviationOnly; page = 1" role="switch"
                    :aria-checked="deviationOnly ? 'true' : 'false'" aria-label="Deviasi Timbang lebih dari 1%"
                    class="flex min-h-10 min-w-0 items-center rounded-lg border border-line-soft/70 bg-canvas px-2.5 py-1.5 transition-colors hover:border-brand sm:shrink-0"
                    :class="deviationOnly ? 'border-brand bg-surface-muted' : ''">
                    <span class="min-w-0 text-left gpa-meta font-semibold text-ink">
                        Deviasi Timbang > 1%
                    </span>
                </button>

                <button type="button" x-cloak x-show="hasFilters()" @click="resetFilters()"
                    class="justify-self-end rounded-lg border border-line-soft bg-surface px-3 py-2 gpa-meta font-semibold text-ink-body transition-colors hover:bg-surface-muted hover:text-ink sm:shrink-0 sm:border-0 sm:bg-transparent sm:px-2 sm:underline sm:underline-offset-4">
                    Reset filter
                </button>
            </div>

            <label class="order-1 relative flex w-full min-w-0 items-center sm:order-none sm:w-72 sm:shrink-0">
                <span class="sr-only">Cari no PO, nama komoditas, supir, plat nomor...</span>
                <x-gpa.icon name="search" class="pointer-events-none absolute left-3.5 h-3.5 w-3.5 text-ink-body" />
                <input type="search" x-model.debounce.200ms="search" @input="page = 1"
                    placeholder="Cari no PO, nama komoditas, supir, plat nomor..."
                    class="gpa-control h-10 w-full min-w-0 rounded-lg border-line-soft bg-surface pl-10 text-xs">
            </label>
        </section>

        {{-- ------------------------------------------------------------------ --}}
        {{-- Tabel pesanan --}}
        {{-- ------------------------------------------------------------------ --}}
        <section class="gpa-card overflow-hidden">
            <div class="hidden md:block gpa-scroll-x">
                <table class="w-full min-w-[980px] table-fixed border-collapse">
                    <caption class="sr-only">Daftar pesanan klien beserta hasil timbangan netto, surat jalan, status, dan tagihan final</caption>
                    <thead>
                        <tr class="border-b border-line-soft/80 bg-surface-shell">
                            <th scope="col" class="w-[15%] px-4 py-3 gpa-micro-bold text-ink-body text-left">Pesanan</th>
                            <th scope="col" class="w-[20%] px-4 py-3 gpa-micro-bold text-ink-body text-left">Komoditas</th>
                            <th scope="col" class="w-[13%] px-4 py-3 gpa-micro-bold text-ink-body text-left">Berat</th>
                            <th scope="col" class="w-[17%] px-4 py-3 gpa-micro-bold text-ink-body text-left">Pengiriman</th>
                            <th scope="col" class="w-[14%] px-4 py-3 gpa-micro-bold text-ink-body text-left">Status</th>
                            <th scope="col" class="w-[12%] px-4 py-3 gpa-micro-bold text-ink-body text-left">Nilai</th>
                            <th scope="col" class="w-[9%] px-4 py-3 gpa-micro-bold text-ink-body text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr x-show="isVisible(@js($order))"
                                class="border-b border-line-soft/40 align-top">
                                <td class="align-middle px-4 py-3.5">
                                    <p class="whitespace-nowrap font-mono text-[12px] font-bold leading-5 text-ink">{{ $order['po'] }}</p>
                                    <p class="mt-1 gpa-micro text-ink-body">{{ $order['date'] }}</p>
                                </td>

                                <td class="align-middle px-4 py-3.5">
                                    <p class="text-xs font-semibold leading-4 text-ink">{{ $order['commodities'] }}</p>
                                </td>

                                <td class="align-middle px-4 py-3.5">
                                    @if ($order['weight'] !== null)
                                        <p class="text-sm font-bold text-ink">{{ $order['weight_label_value'] }} {{ $order['weight_label'] }}</p>
                                        <p class="mt-1 gpa-micro {{ ($order['deviation_percent'] ?? 0) > 1 ? 'text-warning-deep' : 'text-success-deep' }}">
                                            {{ $order['deviation_label'] }}
                                        </p>
                                    @else
                                        <p class="text-xs text-ink-body">{{ $order['weight_pending'] }}</p>
                                    @endif
                                </td>

                                <td class="align-middle px-4 py-3.5">
                                    @if (! empty($order['sj']))
                                        <p class="text-xs font-bold text-ink">{{ $order['sj'] }}</p>
                                        <p class="mt-1 gpa-micro text-ink-body">{{ $order['vehicle'] ?: $order['driver_note'] }}</p>
                                    @else
                                        <p class="text-xs text-ink-body">Belum ada surat jalan</p>
                                    @endif
                                </td>

                                <td class="align-middle px-4 py-3.5">
                                    <span @class([
                                        'inline-flex items-center gap-1.5 rounded-full px-2 py-1 gpa-micro-bold ring-1 ring-inset',
                                        $statusStyles[$order['status_tone']],
                                    ])>
                                        <span @class([
                                            'h-1.5 w-1.5 shrink-0 rounded-full',
                                            $statusDotStyles[$order['status_tone']],
                                        ]) aria-hidden="true"></span>
                                        {{ $order['status'] }}
                                    </span>
                                </td>

                                <td class="align-middle px-4 py-3.5 text-right">
                                    <p class="text-sm font-bold text-ink">{{ $rupiah($order['total']) }}</p>
                                </td>

                                <td class="align-middle px-4 py-3.5 text-center">
                                    <a href="{{ route('klien.pesanan.show', $order['id']) }}"
                                        class="inline-flex h-8 items-center justify-center rounded-lg border border-line-hair bg-surface px-3 gpa-micro-bold text-ink transition-colors hover:bg-surface-muted">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="md:hidden flex flex-col gap-2 p-2">
                @foreach ($orders as $order)
                    <article x-show="isVisible(@js($order))"
                        class="flex flex-col gap-2.5 rounded-lg border border-line-hair bg-surface p-3 shadow-sm">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="break-words font-mono text-[12px] font-bold leading-5 text-ink">{{ $order['po'] }}</p>
                                <p class="mt-0.5 gpa-micro text-ink-body">{{ $order['date'] }}, {{ $order['time'] }}</p>
                            </div>
                            <span @class([
                                'inline-flex shrink-0 items-center gap-1.5 rounded px-2 py-1 text-[9px] font-bold uppercase leading-3 tracking-[0.45px] ring-1 ring-inset',
                                $statusStyles[$order['status_tone']],
                            ])>
                                <span @class([
                                    'h-1.5 w-1.5 shrink-0 rounded-full',
                                    $statusDotStyles[$order['status_tone']],
                                ]) aria-hidden="true"></span>
                                {{ $order['status'] }}
                            </span>
                        </div>

                        <div class="min-w-0">
                            <p class="text-xs font-semibold leading-4 text-ink">{{ $order['commodities'] }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-x-3 gap-y-2 border-t border-line-faint pt-2 text-[10px]">
                            <div class="flex flex-col gap-0.5">
                                <span class="text-ink-quiet">Berat</span>
                                @if ($order['weight'] !== null)
                                    <span class="font-semibold text-ink">{{ $order['weight_label_value'] }} {{ $order['weight_label'] }}</span>
                                    <span @class([
                                        'font-semibold',
                                        'text-warning-deep' => ($order['deviation_percent'] ?? 0) > 1,
                                        'text-success-deep' => ($order['deviation_percent'] ?? 0) <= 1,
                                    ])>{{ $order['deviation_label'] }}</span>
                                @else
                                    <span class="text-ink-body">{{ $order['weight_pending'] }}</span>
                                @endif
                            </div>
                            <div class="flex flex-col gap-0.5">
                                <span class="text-ink-quiet">Surat Jalan</span>
                                <span class="font-medium text-ink">{{ $order['sj'] ?: $order['sj_pending'] }}</span>
                                @if (! empty($order['vehicle']))
                                    <span class="text-ink-body">{{ $order['vehicle'] }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-end justify-between gap-2 border-t border-line-faint pt-2">
                            <div>
                                <p class="text-sm font-bold leading-5 text-ink">{{ $rupiah($order['total']) }}</p>
                            </div>
                            <a href="{{ route('klien.pesanan.show', $order['id']) }}"
                                class="inline-flex h-8 shrink-0 items-center justify-center rounded-lg border border-line-hair bg-surface px-3 gpa-micro-bold text-ink transition-colors hover:bg-surface-muted">
                                Detail
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <p x-cloak x-show="visibleCount() === 0"
                class="px-6 py-10 text-center gpa-body text-ink-body">
                Tidak ada pesanan yang cocok dengan filter aktif.
            </p>

            <div
                class="flex flex-col gap-3 border-t border-line-soft/60 bg-surface-shell px-4 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex flex-wrap items-center gap-2 gpa-meta-lg text-ink-body">
                    <span x-text="summaryLabel()">{{ $pagination['total'] }} pesanan aktif</span>
                </div>

                <nav class="flex items-center gap-1" aria-label="Navigasi halaman pesanan" x-show="lastPage > 1">
                    <button type="button" @click="goToPage(page - 1)"
                        :disabled="page === 1"
                        class="rounded bg-canvas px-2.5 py-1 gpa-meta-lg font-semibold text-ink outline outline-1 outline-line-board transition-colors enabled:hover:bg-surface-muted disabled:opacity-40 cursor-pointer disabled:cursor-not-allowed">
                        Sebelumnya
                    </button>

                    <template x-for="number in pageNumbers()" :key="number">
                        <button type="button" @click="goToPage(number)"
                            :class="page === number ? 'bg-ink text-white' : 'bg-surface-pill text-ink-body hover:bg-surface-disabled'"
                            class="rounded px-2.5 py-1 gpa-meta-lg font-semibold transition-colors cursor-pointer"
                            :aria-current="page === number ? 'page' : null"
                            x-text="number"></button>
                    </template>

                    <button type="button" @click="goToPage(page + 1)"
                        :disabled="page === lastPage"
                        class="rounded bg-canvas px-2.5 py-1 gpa-meta-lg font-semibold text-ink outline outline-1 outline-line-board transition-colors enabled:hover:bg-surface-muted disabled:opacity-40 cursor-pointer disabled:cursor-not-allowed">
                        Selanjutnya
                    </button>
                </nav>
            </div>
        </section>
    </div>

    @if (session('success') || session('info'))
        <script>
            try {
                localStorage.removeItem('gpa.draft.po');
                localStorage.setItem('gpa.cart.emptied', '1');
                localStorage.setItem('gpa.cart.submitted', '1');
                localStorage.removeItem('gpa_client_po_draft');
                localStorage.setItem('gpa_client_cart_emptied', 'true');
                window.dispatchEvent(new CustomEvent('gpa:draft-synced'));
            } catch (e) {}
        </script>
    @endif
@endsection
