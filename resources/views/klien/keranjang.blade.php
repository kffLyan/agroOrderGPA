@extends('layouts.klien')

@section('title', 'Keranjang & Draft Purchase Order')

@php
    $user = $user ?? auth()->user();
    $isB2b = ($user->client_type === 'B2B_KONTRAK');

    $commodities = $commodities ?? ($products ?? collect())->map(
        fn ($product) => (new \App\Http\Resources\Klien\KeranjangKomoditasResource($product, $activeContracts ?? collect(), $stockMap ?? []))->toArray(request())
    )->values()->all();

    $defaultDeliveryDate = $defaultDeliveryDate ?? now()->addDay()->format('Y-m-d');
    $defaultAddress = $defaultAddress ?? ($user->address ?: '');

    $docks = $docks ?? [
        [
            'key'      => 'dock-utama',
            'name'     => $user->company_name ?: ($user->name ?: 'Alamat Terdaftar'),
            'address'  => $defaultAddress,
            'chip'     => 'Alamat Utama',
            'access'   => 'Akses Pengiriman Terdaftar',
        ],
    ];

    $receivingRoster = $receivingRoster ?? [
        [
            'name'  => $user->pic_name ?: $user->name,
            'role'  => 'PIC Penerima Klien',
            'phone' => $user->pic_phone ?: ($user->phone ?: '—'),
        ],
    ];

    $demoLines = $demoLines ?? [];

    $taxSettings = $taxSettings ?? app(\App\Services\TataKelolaService::class)->getTaxSettings();
    $shippingSettings = $shippingSettings ?? app(\App\Services\TataKelolaService::class)->getShippingSettings();

    $cartDefaults = $cartDefaults ?? [
        'date'              => $defaultDeliveryDate,
        'window'            => '04:00 - 06:00 WIB (Subuh)',
        'driver_note'       => 'Harap konfirmasi ke PIC dock penerimaan 30 menit sebelum armada tiba.',
        'dock'              => 'dock-utama',
        'docks'             => $docks,
        'default_address'   => $defaultAddress,
        'payment'           => $isB2b ? 'TEMPO_TOP' : 'TRANSFER_BANK',
        'status'            => 'Draf Siap Diajukan',
        'submitted_status'  => 'Menunggu Verifikasi Sekretaris',
        'tax_settings'      => $taxSettings,
        'shipping_settings' => $shippingSettings,
    ];
@endphp

@section('content')
    <div x-data="clientCart(@js($commodities), @js($demoLines), @js($cartDefaults))"
        class="flex flex-col gap-4">

        {{-- ---------------------------------------------------------------- --}}
        {{-- Judul halaman + batas submit --}}
        {{-- ---------------------------------------------------------------- --}}
        <div class="gpa-card flex items-center px-5 py-4 ring-1 ring-line-hair shadow-sub">
            <div class="flex min-w-0 flex-col gap-1">
                <h1 class="font-sans text-lg font-bold leading-6 text-ink sm:text-xl">
                    Keranjang Pesanan
                </h1>
            </div>
        </div>

        {{-- ---------------------------------------------------------------- --}}
        {{-- Peringatan Standar Operasional Pengiriman --}}
        {{-- ---------------------------------------------------------------- --}}
        <section
            class="flex flex-col gap-3 rounded-xl border border-warning/30 bg-warning-cream px-4 py-3 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <div class="flex min-w-0 items-start gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-warning-caution/15 text-warning-caution">
                    <x-gpa.icon name="clock" class="h-4 w-4" />
                </span>
                <div class="min-w-0">
                    <h2 class="text-sm font-bold leading-5 text-ink">
                        Jadwal Panen &amp; Pengiriman
                    </h2>
                    <p class="mt-0.5 gpa-meta leading-5 text-ink-body">
                        Pesan sebelum <strong class="text-ink">16:00 WIB</strong>, komoditas dipanen sore ini dan tiba <strong class="text-ink">04:00–06:00 WIB</strong> besok.
                    </p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-2 pl-12 sm:flex sm:shrink-0 sm:pl-0">
                <div class="rounded-lg border border-warning/20 bg-surface px-3 py-2 text-center">
                    <p class="gpa-micro text-ink-body">Pesan sebelum</p>
                    <p class="mt-0.5 text-sm font-bold text-ink">16:00 WIB</p>
                </div>
                <div class="rounded-lg border border-warning/20 bg-surface px-3 py-2 text-center">
                    <p class="gpa-micro text-ink-body">Tiba</p>
                    <p class="mt-0.5 text-sm font-bold text-ink">04:00–06:00</p>
                </div>
            </div>
        </section>

        {{-- ---------------------------------------------------------------- --}}
        {{-- Dua kolom: item & logistik  |  ringkasan estimasi PO --}}
        {{-- ---------------------------------------------------------------- --}}
        <div class="grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_22rem] xl:gap-6">
            <div class="flex min-w-0 flex-col gap-6">
                {{-- ---------------------------------------------------------------- --}}
                {{-- 01 Daftar item keranjang --}}
                {{-- ---------------------------------------------------------------- --}}
                <section class="gpa-card overflow-hidden">
                    <header class="flex items-center justify-between gap-3 border-b border-line-hair px-4 py-3 sm:px-5">
                        <div class="flex min-w-0 items-center gap-2.5">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-md bg-surface-pill gpa-micro-bold text-ink">01</span>
                            <div class="min-w-0">
                                <h2 class="text-base font-bold leading-5 text-ink">Komoditas Pesanan</h2>
                                <p class="mt-0.5 gpa-micro text-ink-body">
                                    <span class="font-bold text-ink" x-text="itemCount()"></span> item
                                </p>
                            </div>
                        </div>
                        <span class="shrink-0 rounded-full bg-accent px-2 py-1 gpa-micro-bold text-success-ink">
                            Harga terkunci
                        </span>
                    </header>

                    <div class="flex flex-col">
                        <template x-for="line in lines" :key="`cart-${line.key}`">
                            <div class="flex items-start gap-3 border-b border-line-hair p-3 sm:gap-4 sm:p-4">
                                <div class="relative h-20 w-20 shrink-0 overflow-hidden rounded-lg border border-line-hair bg-surface-muted sm:h-24 sm:w-24">
                                    <img :src="line.image_url || '{{ asset('gpaleaves.png') }}'" :alt="line.name"
                                        class="h-full w-full object-cover"
                                        loading="lazy"
                                        x-on:error="$event.target.src = '{{ asset('gpaleaves.png') }}'">
                                </div>

                                <div class="flex min-w-0 flex-1 flex-col gap-2">
                                    <div class="flex min-w-0 items-start justify-between gap-2">
                                        <div class="min-w-0">
                                            <p class="gpa-micro text-ink-quiet">
                                                <span x-text="line.sku"></span>
                                            </p>
                                            <h3 class="truncate text-sm font-bold leading-5 text-ink sm:text-base"
                                                x-text="line.name"></h3>
                                        </div>
                                        <div class="flex shrink-0 items-center gap-1">
                                            <span class="rounded-full bg-accent px-2 py-0.5 gpa-micro-bold text-success-ink"
                                                x-text="line.grade"></span>
                                            <button type="button" @click="removeLine(line.key)"
                                                aria-label="Hapus komoditas dari keranjang"
                                                class="flex h-8 w-8 items-center justify-center rounded-lg text-ink-quiet transition-colors hover:bg-danger-soft hover:text-danger">
                                                <x-gpa.icon name="trash" class="h-3.5 w-3.5" />
                                            </button>
                                        </div>
                                    </div>

                                    <p class="hidden text-xs leading-4 text-ink-body sm:block" x-text="line.packaging"></p>

                                    <div class="grid grid-cols-[minmax(0,1fr)_auto] items-end gap-x-3 gap-y-2 border-t border-line-faint pt-2 sm:grid-cols-[minmax(0,1fr)_auto_minmax(7rem,auto)] sm:items-center">
                                        <div>
                                            <p class="gpa-micro text-ink-quiet">Harga</p>
                                            <p class="mt-0.5 text-sm font-bold leading-5 text-ink">
                                                <span x-text="money(line.price)"></span>/kg
                                            </p>
                                        </div>

                                        <div class="flex flex-col items-end">
                                            <p class="gpa-micro text-ink-quiet">Volume</p>
                                            <div class="flex h-8 items-center overflow-hidden rounded-lg border border-line-hair bg-surface focus-within:border-brand">
                                                <button type="button" @click="stepBy(line.key, -1)"
                                                    aria-label="Kurangi volume"
                                                    class="flex h-8 w-8 items-center justify-center text-ink transition-colors hover:bg-surface-shell">
                                                    <span class="text-base font-bold leading-none">-</span>
                                                </button>
                                                <label class="sr-only" :for="`qty-${line.key}`">Volume kg</label>
                                                <input :id="`qty-${line.key}`" type="number"
                                                    :value="line.qty"
                                                    @input="setQty(line.key, $event.target.value)"
                                                    class="w-12 border-x border-line-faint bg-transparent px-1 text-center text-sm font-bold text-ink outline-none gpa-mono-xs">
                                                <button type="button" @click="stepBy(line.key, 1)"
                                                    aria-label="Tambah volume"
                                                    class="flex h-8 w-8 items-center justify-center text-ink transition-colors hover:bg-surface-shell">
                                                    <x-gpa.icon name="plus" class="h-3 w-3" />
                                                </button>
                                            </div>
                                        </div>

                                        <div class="col-span-2 flex items-center justify-between gap-2 sm:col-span-1 sm:block sm:text-right">
                                            <p class="gpa-micro text-ink-quiet sm:mb-0.5">Subtotal</p>
                                            <p class="font-bold text-ink" x-text="money(line.qty * line.price)"></p>
                                        </div>
                                    </div>

                                    <p class="gpa-micro text-ink-quiet">
                                        Stok <span class="font-bold text-ink"><span x-text="line.stock"></span> kg</span>
                                        · <span :class="bufferTone(line) === 'caution' ? 'font-bold text-warning-caution' : 'text-success-deep'" x-text="bufferState(line)"></span>
                                    </p>
                                </div>
                            </div>
                        </template>

                        <div x-show="empty()" x-cloak class="flex flex-col items-center gap-2 p-10 text-center">
                            <x-gpa.icon name="cart" class="h-6 w-6 text-ink-quiet" />
                            <p class="gpa-section-title text-ink">Keranjang masih kosong</p>
                            <p class="max-w-sm gpa-body text-ink-body">
                                Pilih komoditas dari katalog untuk mulai membuat pesanan.
                            </p>
                            <a href="{{ route('klien.katalog') }}"
                                class="mt-1 inline-flex items-center gap-2 rounded-lg border border-line-hair bg-surface-shell px-3.5 py-2 transition-colors hover:border-brand">
                                <x-gpa.icon name="grid" class="h-3.5 w-3.5 text-ink" />
                                <span class="gpa-meta-lg text-ink">Buka Katalog</span>
                            </a>
                        </div>
                    </div>

                    <footer class="flex flex-col gap-2 border-t border-line-hair bg-surface p-4 sm:flex-row sm:items-center sm:justify-between">
                        <a href="{{ route('klien.katalog') }}"
                            class="inline-flex items-center justify-center gap-2 rounded-lg border border-success px-3.5 py-2 transition-colors hover:bg-success-soft">
                            <x-gpa.icon name="plus" class="h-3.5 w-3.5 text-ink" />
                            <span class="gpa-meta-lg font-bold text-ink">Tambah Komoditas</span>
                        </a>

                        <button type="button" @click="clearCart()"
                            class="inline-flex items-center justify-center gap-1.5 rounded-lg px-3 py-2 transition-colors hover:bg-danger-soft">
                            <x-gpa.icon name="trash" class="h-3.5 w-3.5 text-ink-quiet" />
                            <span class="gpa-meta-lg text-ink-quiet">Kosongkan</span>
                        </button>
                    </footer>
                </section>

                {{-- ---------------------------------------------------------------- --}}
                {{-- 02 Parameter pengiriman & logistik --}}
                {{-- ---------------------------------------------------------------- --}}
                <section class="gpa-card flex flex-col gap-5 p-4 sm:p-5">
                    <div class="flex items-center gap-2.5 border-b border-line-hair pb-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-md bg-surface-pill gpa-micro-bold text-ink">02</span>
                        <div class="min-w-0">
                            <h2 class="text-base font-bold leading-5 text-ink">
                                Pengiriman &amp; Lokasi
                            </h2>
                            <p class="mt-0.5 gpa-micro text-ink-body">Atur waktu dan tempat penerimaan</p>
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="flex flex-col gap-1">
                            <label for="tanggal-pengiriman" class="gpa-label">Tanggal Tiba</label>
                            <div class="relative">
                                <input id="tanggal-pengiriman" type="date" x-model="deliveryDate"
                                    min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                    class="gpa-control h-10 pr-9 font-bold">
                                <x-gpa.icon name="calendar" class="pointer-events-none absolute right-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-ink-quiet" />
                            </div>
                            <p class="gpa-hint">Minimal H+1</p>
                        </div>

                        <div class="flex flex-col gap-1">
                            <label for="jendela-dock" class="gpa-label">Waktu Tiba</label>
                            <div class="relative">
                                <select id="jendela-dock" x-model="dockWindow" class="gpa-control h-10 appearance-none pr-9 font-bold text-ink">
                                    <option value="04:00 - 06:00 WIB (Subuh)">04:00 - 06:00 WIB (Subuh)</option>
                                    <option value="07:00 - 09:00 WIB (Pagi)">07:00 - 09:00 WIB (Pagi)</option>
                                </select>
                                <x-gpa.icon name="clock" class="pointer-events-none absolute right-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-ink-quiet" />
                            </div>
                            <p class="gpa-hint text-ink-body">Bongkar maksimal 30 menit</p>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="gpa-label">Alamat Tujuan</p>
                            <div class="flex items-center gap-1 rounded-lg border border-line-hair bg-surface-shell p-1">
                                <button type="button" @click="dockMode = 'preset'"
                                    :class="dockMode === 'preset' ? 'bg-surface font-bold text-ink shadow-sm' : 'text-ink-quiet hover:text-ink'"
                                    class="rounded-md px-2.5 py-1 text-xs transition">
                                    Terdaftar
                                </button>
                                <button type="button" @click="dockMode = 'custom'"
                                    :class="dockMode === 'custom' ? 'bg-surface font-bold text-ink shadow-sm' : 'text-ink-quiet hover:text-ink'"
                                    class="rounded-md px-2.5 py-1 text-xs transition">
                                    Alamat Baru
                                </button>
                            </div>
                        </div>

                        {{-- Mode Alamat Profil / Preset --}}
                        <div x-show="dockMode === 'preset'" class="flex flex-col gap-3">
                            <div class="grid gap-3 md:grid-cols-2">
                                @foreach ($docks as $dock)
                                    <button type="button" @click="selectDock(@js($dock['key']), @js($dock['address']))" role="radio"
                                        :aria-checked="dock === @js($dock['key'])"
                                        class="flex flex-col items-start rounded-lg p-3 text-left transition-colors"
                                        :class="dock === @js($dock['key'])
                                            ? 'bg-surface-muted shadow-sub outline outline-2 outline-ink'
                                            : 'bg-surface outline outline-1 outline-line-hair hover:outline-brand'">
                                        <span class="flex w-full items-start gap-2.5">
                                            <span class="mt-0.5 flex h-3.5 w-3.5 shrink-0 items-center justify-center rounded-full"
                                                :class="dock === @js($dock['key']) ? 'bg-ink' : 'bg-surface-pill'">
                                                <span class="h-1.5 w-1.5 rounded-full bg-white"
                                                    :class="dock === @js($dock['key']) ? '' : 'opacity-0'"></span>
                                            </span>

                                            <span class="flex min-w-0 flex-col gap-0.5">
                                                <span class="text-sm font-bold leading-5 text-ink">{{ $dock['name'] }}</span>
                                                <span class="text-xs leading-4 text-ink-body">{{ $dock['address'] }}</span>
                                                <span class="gpa-micro text-ink-quiet">{{ $dock['chip'] }} · {{ $dock['access'] }}</span>
                                            </span>
                                        </span>
                                    </button>
                                @endforeach
                            </div>

                            <div>
                                <label class="gpa-hint mb-1 block font-medium text-ink-body">Rincian alamat (opsional)</label>
                                <textarea x-model="deliveryAddress" rows="2"
                                    placeholder="Nomor gedung, pintu masuk, atau patokan..."
                                    class="gpa-control w-full p-2.5"></textarea>
                            </div>
                        </div>

                        {{-- Mode Alamat / Titik Gudang Kustom Baru --}}
                        <div x-show="dockMode === 'custom'" x-cloak class="grid gap-3 rounded-lg border border-line-hair bg-surface-shell/60 p-3 sm:grid-cols-2">
                            <div>
                                <label class="gpa-label mb-1 block">Nama Tujuan *</label>
                                <input type="text" x-model="customDockName" placeholder="Contoh: Gudang Cabang Dago"
                                    class="h-10 w-full rounded-lg border border-line-strong bg-surface px-3 text-xs text-ink focus:border-brand focus:ring-0">
                            </div>
                            <div>
                                <label class="gpa-label mb-1 block">Alamat Lengkap *</label>
                                <textarea x-model="customDockAddress" rows="2"
                                    placeholder="Jl., kelurahan, kecamatan, kota, dan patokan..."
                                    class="w-full rounded-lg border border-line-strong bg-surface p-2.5 text-xs text-ink focus:border-brand focus:ring-0"></textarea>
                            </div>
                        </div>
                    </div>

                    {{-- PIC Penerimaan Barang --}}
                    <div class="relative flex flex-col gap-3 rounded-lg border border-line-hair bg-surface-shell p-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex min-w-0 items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand">
                                <x-gpa.icon name="user" class="h-4 w-4 text-accent" />
                            </span>
                            <div class="flex min-w-0 flex-col">
                                <p class="gpa-micro text-ink-quiet">
                                    <span x-show="picMode === 'preset'">PIC Penerimaan</span>
                                    <span x-show="picMode === 'custom'" class="font-bold text-brand">PIC Pesanan</span>
                                </p>
                                <p class="mt-0.5 truncate font-inter text-sm font-bold leading-5 text-ink">
                                    <template x-if="picMode === 'preset'">
                                        <span>
                                            <span x-text="@js($receivingRoster)[pic]?.name"></span>
                                        </span>
                                    </template>
                                    <template x-if="picMode === 'custom'">
                                        <span x-text="customPicName || 'Belum diisi'"></span>
                                    </template>
                                </p>
                                <p class="gpa-meta text-ink-body"
                                    x-text="picMode === 'preset' ? @js($receivingRoster)[pic]?.phone : (customPicPhone || 'Belum ada kontak')"></p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <button type="button" @click="togglePic()"
                                class="shrink-0 self-end rounded-lg border border-line-hair bg-surface px-3 py-2 gpa-meta-lg font-bold text-ink transition-colors hover:border-brand sm:self-auto">
                                <span x-text="picMode === 'custom' ? 'Ubah PIC' : 'Ganti PIC'"></span>
                            </button>
                        </div>

                        <div x-show="picOpen" x-cloak @click.outside="picOpen = false"
                            class="absolute right-3 top-full z-30 mt-1 flex w-80 flex-col gap-2 rounded-xl border border-line-hair bg-surface p-3 shadow-2xl">
                            <div class="border-b border-line-hair pb-2">
                                <p class="text-xs font-bold text-ink">Pilih PIC Penerima</p>
                                <p class="text-[10px] text-ink-quiet">Orang yang menerima pesanan saat tiba.</p>
                            </div>

                            <div class="flex flex-col gap-1">
                                <span class="text-[10px] font-bold uppercase text-ink-quiet">PIC Terdaftar di Profil:</span>
                                @foreach ($receivingRoster as $index => $person)
                                    <button type="button" @click="changePic(@js($index))"
                                        class="flex flex-col items-start rounded-lg border border-transparent p-2 text-left transition-colors hover:border-line-hair hover:bg-surface-shell"
                                        :class="picMode === 'preset' && pic === @js($index) ? 'bg-surface-muted border-line-hair' : ''">
                                        <span class="font-inter text-xs font-bold text-ink">{{ $person['name'] }}</span>
                                        <span class="gpa-micro text-ink-quiet">{{ $person['role'] }}</span>
                                        <span class="gpa-meta text-ink-body">{{ $person['phone'] }}</span>
                                    </button>
                                @endforeach
                            </div>

                            <div class="flex flex-col gap-2 border-t border-line-hair pt-2">
                                <span class="text-[10px] font-bold uppercase text-brand">Atau PIC Baru:</span>
                                <div>
                                    <label class="mb-0.5 block text-[10px] text-ink-quiet">Nama PIC</label>
                                    <input type="text" x-model="customPicName" placeholder="Contoh: Bpk. Rudi Hermawan"
                                        @input="picMode = 'custom'"
                                        class="h-8 w-full rounded border border-line-strong bg-surface px-2.5 text-xs text-ink focus:border-brand focus:ring-0">
                                </div>
                                <div>
                                    <label class="mb-0.5 block text-[10px] text-ink-quiet">Nomor Telepon PIC</label>
                                    <input type="text" x-model="customPicPhone" placeholder="Contoh: 0812-3456-7890"
                                        @input="picMode = 'custom'"
                                        class="h-8 w-full rounded border border-line-strong bg-surface px-2.5 text-xs text-ink focus:border-brand focus:ring-0">
                                </div>
                                <button type="button" @click="picMode = 'custom'; picOpen = false"
                                    :disabled="!customPicName"
                                    class="w-full rounded bg-ink py-1.5 text-xs font-bold text-white hover:bg-brand-deep disabled:opacity-50">
                                    Gunakan PIC Ini
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="catatan-supir" class="gpa-label">Catatan untuk Supir</label>
                        <textarea id="catatan-supir" rows="3" x-model="driverNote"
                            placeholder="Contoh: akses pintu gudang samping, hubungi penerima sebelum tiba..."
                            class="gpa-control min-h-[5.5rem] text-sm"></textarea>
                    </div>
                </section>
            </div>

            {{-- ------------------------------------------------------------------ --}}
            {{-- Ringkasan estimasi PO --}}
            {{-- ------------------------------------------------------------------ --}}
            <div class="flex min-w-0 flex-col gap-3 xl:sticky xl:top-24">
                <section class="gpa-card flex flex-col gap-3 p-4 lg:p-5">
                    <header class="flex items-center justify-between border-b border-line-hair pb-3">
                        <h2 class="text-base font-bold leading-5 text-ink">Ringkasan PO</h2>
                        <span class="gpa-micro text-ink-quiet">Draft {{ date('Ymd') }}</span>
                    </header>

                    <dl class="flex flex-col gap-2">
                        <div class="flex items-center justify-between gap-3">
                            <dt class="gpa-meta text-ink-body">Komoditas (<span x-text="itemCount()"></span> SKU)</dt>
                            <dd class="gpa-meta-lg font-bold text-ink" x-text="money(subtotal())"></dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="gpa-meta text-ink-body">Berat</dt>
                            <dd class="gpa-meta-lg font-bold text-ink"><span x-text="totalWeight()"></span> kg</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="gpa-meta text-ink-body">Pengiriman</dt>
                            <dd class="gpa-micro font-bold text-ink-quiet">Verifikasi</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="gpa-meta text-ink-body">PPN</dt>
                            <dd class="gpa-meta-lg font-bold text-ink" x-text="taxRate() === 0 ? 'Rp 0' : money(tax())"></dd>
                        </div>
                    </dl>

                    <div class="flex items-end justify-between gap-3 rounded-lg bg-surface-muted px-3 py-3">
                        <div>
                            <p class="gpa-micro text-ink-body">Total estimasi</p>
                            <p class="mt-0.5 text-xl font-extrabold leading-6 text-ink" x-text="money(grandTotal())"></p>
                        </div>
                        <span class="rounded bg-surface-pill px-2 py-1 gpa-micro-bold text-ink-body">{{ $isB2b ? 'Kontrak' : 'Reguler' }}</span>
                    </div>

                    {{-- Status pembayaran ringkas --}}
                    @if ($isB2b)
                        <div class="rounded-lg border border-line-hair bg-surface-shell/70 p-3">
                            <div class="flex items-center justify-between gap-3">
                                <p class="gpa-meta font-bold text-ink">Tempo 30 hari</p>
                                <p class="gpa-micro text-success-deep">
                                    Sisa Rp {{ number_format($creditAvailable ?? 0, 0, ',', '.') }}
                                </p>
                            </div>
                            @if (!empty($isFrozen))
                                <p class="mt-2 gpa-micro leading-4 text-danger">
                                    Plafon dibekukan. PO belum dapat diajukan.
                                </p>
                            @else
                                <p x-cloak x-show="grandTotal() > {{ (float) ($creditAvailable ?? 0) }}"
                                    class="mt-2 gpa-micro leading-4 text-warning-deep">
                                    Total pesanan melebihi sisa plafon dan perlu verifikasi.
                                </p>
                            @endif
                        </div>
                    @else
                        <div class="rounded-lg border border-line-hair bg-surface-shell/70 p-3">
                            <p class="gpa-meta font-bold text-ink">Bayar setelah PO disetujui</p>
                            <p class="mt-1 gpa-micro leading-4 text-ink-body">
                                Invoice diterbitkan setelah verifikasi stok. Kemudian unggah bukti transfer.
                            </p>
                        </div>
                    @endif

                    {{-- Form Nyata Pengiriman Order ke Server --}}
                    <form id="order-submit-form" action="{{ route('klien.pesanan.store') }}" method="POST" class="pt-2"
                        @submit="handleOrderSubmit($event)">
                        @csrf
                        <input type="hidden" name="submission_token" value="{{ (string) \Illuminate\Support\Str::uuid() }}">
                        <input type="hidden" name="target_delivery_date" :value="deliveryDate" value="{{ $defaultDeliveryDate }}">
                        <input type="hidden" name="delivery_address" :value="getFinalDeliveryAddress()">
                        <input type="hidden" name="payment_method" value="{{ $isB2b ? 'TEMPO_TOP' : 'TRANSFER_BANK' }}">

                        {{-- Hidden inputs untuk items --}}
                        <template x-for="(line, idx) in lines" :key="`input-${line.key}`">
                            <div>
                                <input type="hidden" :name="`items[${idx}][product_id]`" :value="line.id || (commodities.find(c => c.key === line.key)?.id) || (parseInt(String(line.key).replace(/\D/g, '')) || 1)">
                                <input type="hidden" :name="`items[${idx}][quantity]`" :value="line.qty">
                            </div>
                        </template>

                        <div class="flex flex-col gap-2">
                            <button type="submit" :disabled="empty() || isSubmitting || {{ !empty($isFrozen) ? 'true' : 'false' }}"
                                class="inline-flex items-center justify-center gap-2 rounded-lg bg-ink px-4 py-3 shadow-pop transition-colors hover:bg-brand-deep disabled:cursor-not-allowed disabled:opacity-50">
                                <template x-if="!isSubmitting">
                                    <span class="inline-flex items-center gap-2">
                                        <x-gpa.icon name="send" class="h-4 w-4 text-white" />
                                        <span class="font-sans text-sm font-bold uppercase tracking-tight text-white">
                                            Ajukan PO
                                        </span>
                                    </span>
                                </template>
                                <template x-if="isSubmitting">
                                    <span class="inline-flex items-center gap-2">
                                        <svg class="h-4 w-4 animate-spin text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <span class="font-sans text-sm font-bold uppercase tracking-tight text-white">
                                            Mengajukan PO ke Sekretaris...
                                        </span>
                                    </span>
                                </template>
                            </button>

                            <button type="button" @click="saveDraft()" :disabled="isSubmitting"
                                class="inline-flex items-center justify-center gap-2 rounded-lg bg-surface-pill px-4 py-2.5 text-ink-body transition-colors hover:bg-surface-disabled hover:text-ink disabled:opacity-50">
                                <x-gpa.icon name="save" class="h-3 w-3.5 text-ink-quiet" />
                                <span class="gpa-meta-lg font-bold uppercase text-ink">Simpan Draf Pesanan</span>
                            </button>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </div>
@endsection
