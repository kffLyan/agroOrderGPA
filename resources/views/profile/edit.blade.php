@php
    $role = auth()->user()->role ?? 'KLIEN';
    $layout = match($role) {
        'DIREKTUR' => 'layouts.direktur',
        'SEKRETARIS' => 'layouts.sekretaris',
        'KOORDINATOR' => 'layouts.koordinator',
        'ARMADA' => 'layouts.armada',
        default => 'layouts.klien',
    };

    $portalName = match($role) {
        'ARMADA' => 'Portal Armada',
        'DIREKTUR' => 'Portal Direksi',
        'SEKRETARIS' => 'Portal Sekretariat',
        'KOORDINATOR' => 'Portal Koordinator',
        default => 'Portal Klien',
    };

    $roleBadge = match($role) {
        'ARMADA' => 'Awak Armada Logistik',
        'DIREKTUR' => 'Direksi Koperasi GPA',
        'SEKRETARIS' => 'Sekretariat Operasional',
        'KOORDINATOR' => 'Koordinator Panen',
        default => $user->is_b2b ? 'Klien Kontrak B2B' : 'Klien Reguler',
    };

    $titleHeading = match($role) {
        'ARMADA' => 'Profil Awak Armada',
        'DIREKTUR' => 'Profil Direksi Koperasi',
        'SEKRETARIS' => 'Profil Petugas Sekretariat',
        'KOORDINATOR' => 'Profil Koordinator Panen',
        default => 'Profil Akun Klien',
    };

    $titleSubtitle = match($role) {
        'ARMADA' => 'Kelola informasi identitas supir pengiriman dan keamanan kredensial akun logistik Anda.',
        'DIREKTUR' => 'Kelola informasi identitas eksekutif dan keamanan akun pengesahan bisnis Anda.',
        'SEKRETARIS' => 'Kelola informasi staf administrasi operasional dan keamanan kredensial sistem Anda.',
        'KOORDINATOR' => 'Kelola informasi identitas koordinator panen, kontak penugasan lapangan, dan keamanan akun Anda.',
        default => 'Kelola informasi profil perwakilan pengadaan, alamat pengiriman dapur komoditas, dan keamanan akun B2B Anda.',
    };

    $idBadge = match($role) {
        'ARMADA' => 'ID Supir: ARM-' . str_pad($user->id, 2, '0', STR_PAD_LEFT),
        'DIREKTUR' => 'ID Direksi: DIR-' . str_pad($user->id, 2, '0', STR_PAD_LEFT),
        'SEKRETARIS' => 'ID Staf: SEK-' . str_pad($user->id, 2, '0', STR_PAD_LEFT),
        'KOORDINATOR' => 'ID Koordinator: KOR-' . str_pad($user->id, 2, '0', STR_PAD_LEFT),
        default => 'ID Klien: ' . ($clientId ?? ('BYR-KPN-' . str_pad($user->id, 3, '0', STR_PAD_LEFT))),
    };
@endphp
@extends($layout)

@section('title', $titleHeading . ' · AgroOrder GPA')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    {{-- BREADCRUMB & HEADER TITLE --}}
    <div class="gpa-card flex flex-col gap-4 p-4 sm:flex-row sm:items-start sm:justify-between sm:p-5">
        <div>
            <h1 class="font-sans text-2xl font-extrabold leading-tight text-ink sm:text-3xl">
                {{ $titleHeading }}
            </h1>
            <p class="mt-1 gpa-body text-ink-body sm:text-sm">
                {{ $titleSubtitle }}
            </p>
        </div>
        <div class="self-start">
            <span class="inline-flex items-center gap-2 rounded-full bg-surface-pill px-3 py-1.5 gpa-meta-lg font-semibold text-ink">
                <span class="h-2 w-2 rounded-full bg-success-deep"></span>
                <span>{{ $idBadge }}</span>
            </span>
        </div>
    </div>

    {{-- FLASH NOTIFICATIONS --}}
    @if (session('status') === 'profile-updated')
        <div class="gpa-card mt-5 flex flex-wrap items-center justify-between gap-3 border border-success/30 bg-success-soft p-4 text-ink">
            <div class="flex items-center gap-2.5">
                <span class="gpa-meta-lg font-semibold">Data profil dan keamanan berhasil diperbarui serta disinkronkan ke sistem.</span>
            </div>
            <span class="gpa-micro-bold text-success-deep">TERSIMPAN</span>
        </div>
    @endif

    @if (session('status') === 'email-verified-directly')
        <div class="gpa-card mt-5 flex flex-wrap items-center justify-between gap-3 border border-success/30 bg-success-soft p-4 text-ink">
            <div class="flex items-center gap-2.5">
                <span class="gpa-meta-lg font-semibold">Alamat email berhasil diverifikasi langsung! Akun Anda kini berstatus Terverifikasi Resmi.</span>
            </div>
            <span class="gpa-micro-bold text-success-deep">VERIFIKASI SUKSES</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="gpa-card mt-5 border border-danger/30 bg-danger-soft p-4 text-ink">
            <div class="flex items-center gap-2 gpa-meta-lg font-bold">
                <x-gpa.icon name="alert-triangle" class="h-4 w-4 text-danger" />
                <span>Terjadi kesalahan validasi pada formulir profil:</span>
            </div>
            <ul class="mt-2 list-inside list-disc space-y-1 gpa-body text-danger">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- INFO SYNC BANNER --}}
    @if ($role === 'ARMADA')
        <div class="gpa-card mt-6 flex flex-col gap-3 border border-line-soft bg-surface p-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-2.5">
                <span class="rounded-sm bg-brand px-1.5 py-0.5 gpa-micro-bold text-white">INFO</span>
                <p class="gpa-meta-lg text-ink-body">
                    Akun Pengemudi Armada Logistik GPA &bull; Terdaftar resmi di pangkalan <strong>Gudang Sentral Hub</strong>.
                </p>
            </div>
            <div>
                <span class="inline-flex items-center rounded bg-surface-pill px-2.5 py-1 gpa-micro-bold text-ink">
                    ARMADA LOGISTIK
                </span>
            </div>
        </div>
    @elseif ($role === 'DIREKTUR' || $role === 'SEKRETARIS' || $role === 'KOORDINATOR')
        <div class="gpa-card mt-6 flex flex-col gap-3 border border-line-soft bg-surface p-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-2.5">
                <span class="rounded-sm bg-brand px-1.5 py-0.5 gpa-micro-bold text-white">INFO</span>
                <p class="gpa-meta-lg text-ink-body">
                    Akun pengguna internal tingkat <strong>{{ match($role) { 'DIREKTUR' => 'Eksekutif Direksi', 'SEKRETARIS' => 'Staf Sekretariat', 'KOORDINATOR' => 'Koordinator Panen & QC', default => 'Internal' } }}</strong> AgroOrder GPA.
                </p>
            </div>
            <div>
                <span class="inline-flex items-center rounded bg-surface-pill px-2.5 py-1 gpa-micro-bold text-ink">
                    INTERNAL KOPERASI
                </span>
            </div>
        </div>
    @elseif ($isB2b)
        <div class="gpa-card mt-6 flex flex-col gap-3 border border-line-soft bg-surface p-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-2.5">
                <span class="rounded-sm bg-brand px-1.5 py-0.5 gpa-micro-bold text-white">INFO</span>
                <p class="gpa-meta-lg text-ink-body">
                    Data profil disinkronisasi dengan kontrak aktif <span class="font-bold underline decoration-accent decoration-2 underline-offset-2">{{ $contractNumber }}</span>.
                </p>
            </div>
            <div>
                <span class="inline-flex items-center rounded bg-accent px-2.5 py-1 gpa-micro-bold text-ink">
                    STATUS: AKTIF B2B
                </span>
            </div>
        </div>
    @else
        <div class="gpa-card mt-6 flex flex-col gap-3 border border-line-soft bg-surface p-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-2.5">
                <span class="rounded-sm bg-brand px-1.5 py-0.5 gpa-micro-bold text-white">INFO</span>
                <p class="gpa-meta-lg text-ink-body">
                    Status akun saat ini adalah <strong class="text-brand">Klien Reguler (Spot Market)</strong>. Transaksi pemesanan menggunakan metode pembayaran di muka.
                </p>
            </div>
            <div>
                <span class="inline-flex items-center rounded bg-surface-pill px-2.5 py-1 gpa-micro-bold text-ink-body">
                    KLIEN REGULER
                </span>
            </div>
        </div>
    @endif

    {{-- MAIN FORM & SIDEBAR GRID --}}
    <form method="POST" action="{{ route('profile.update') }}" class="mt-6">
        @csrf
        @method('PATCH')

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- LEFT COLUMN: PROFILE FORM (COL-SPAN-8) --}}
            <div class="space-y-6 lg:col-span-8">
                {{-- BOX 01: INFORMASI PROFIL --}}
                <div class="gpa-card p-4 sm:p-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <x-gpa.icon name="user" class="h-4 w-4 text-brand" />
                            <h2 class="gpa-label uppercase tracking-wider text-ink">
                                01. INFORMASI PROFIL {{ $role === 'ARMADA' ? 'PENGEMUDI' : ($role === 'KLIEN' ? '& ENTITAS USAHA' : ($role === 'KOORDINATOR' ? 'KOORDINATOR LAPANGAN' : 'PENGGUNA')) }}
                            </h2>
                        </div>
                        <span class="rounded bg-surface-pill px-2.5 py-1 gpa-micro-bold text-ink-body">
                            TERVERIFIKASI SISTEM
                        </span>
                    </div>

                    <div class="mt-5 space-y-5">
                        {{-- Nama Lengkap --}}
                        <div>
                            <label for="name" class="gpa-label">
                                Nama Lengkap {{ $role === 'ARMADA' ? 'Awak Pengemudi' : ($role === 'KLIEN' ? 'Penanggung jawab' : ($role === 'KOORDINATOR' ? 'Koordinator Panen' : 'Pengguna')) }} <span class="text-danger">*</span>
                            </label>
                            <input id="name" name="name" type="text" required
                                value="{{ old('name', $user->name) }}"
                                placeholder="Contoh: {{ $role === 'ARMADA' ? 'Asep Supriatna' : ($role === 'KOORDINATOR' ? 'Budi Santoso' : 'Hendra Kurniawan') }}"
                                class="gpa-control mt-1.5">
                            @error('name')
                                <p class="gpa-error mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Email & Telepon Grid --}}
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div x-data="{ editingEmail: false }">
                                <label for="email" class="gpa-label">
                                    Alamat Email<span class="text-danger">*</span>
                                </label>
                                <div class="mt-1.5">
                                    <input id="email" name="email" type="email" required
                                        value="{{ old('email', $user->email) }}"
                                        :readonly="!editingEmail"
                                        :class="!editingEmail ? 'bg-surface-sunken cursor-not-allowed text-ink font-medium' : 'bg-surface'"
                                        placeholder="purchasing@kulinerprima.co.id"
                                        class="gpa-control">
                                </div>

                                {{-- Status Verifikasi & Tombol Ubah di Bawah Input (Tidak Menutupi Teks Email) --}}
                                <div class="mt-2 flex flex-wrap items-center gap-2">
                                    @if ($user->hasVerifiedEmail())
                                        <span class="inline-flex items-center gap-1 rounded-full border border-success/30 bg-success-soft px-2.5 py-0.5 gpa-micro-bold text-success-deep">
                                            <x-gpa.icon name="check-circle" class="h-3 w-3 text-success-deep" />
                                            <span>TERVERIFIKASI OTP</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-full border border-warning/40 bg-warning-soft px-2.5 py-0.5 gpa-micro-bold text-warning-deep">
                                            <x-gpa.icon name="alert-triangle" class="h-3 w-3 text-warning-deep" />
                                            <span>BELUM TERVERIFIKASI</span>
                                        </span>
                                    @endif

                                    <button type="button" @click="editingEmail = !editingEmail"
                                        class="gpa-meta-lg font-semibold text-brand hover:underline">
                                        <span x-text="editingEmail ? 'Batal Ubah' : 'Ubah Email'"></span>
                                    </button>
                                </div>

                                <p x-show="editingEmail" class="gpa-hint mt-1.5 text-warning-deep">
                                    Perhatian: Mengubah email akan memperbarui kontak korespondensi resmi akun Anda.
                                </p>
                                @if (! $user->hasVerifiedEmail())
                                    <div x-show="!editingEmail" class="mt-2 flex flex-wrap items-center justify-between gap-2 rounded-lg border border-warning/40 bg-warning-soft px-3 py-2 gpa-body text-ink">
                                        <div class="flex items-center gap-2">
                                            <x-gpa.icon name="alert-triangle" class="h-4 w-4 shrink-0 text-warning-deep" />
                                            <span class="font-medium">Email belum terverifikasi di sistem.</span>
                                        </div>
                                        <button type="submit" form="direct-verify-email-form"
                                            class="inline-flex h-8 items-center gap-1 rounded bg-ink px-2.5 gpa-meta-lg font-bold text-white transition-colors hover:bg-brand-deep">
                                            <x-gpa.icon name="check-circle" class="h-3.5 w-3.5 text-accent" />
                                            <span>Verifikasi Sekarang</span>
                                        </button>
                                    </div>
                                @endif
                                @error('email')
                                    <p class="gpa-error mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="phone" class="gpa-label">
                                    Nomor Telepon <span class="text-danger">*</span>
                                </label>
                                <input id="phone" name="phone" type="text"
                                    value="{{ old('phone', $user->phone ?? '0812-3456-7890') }}"
                                    placeholder="0812-3456-7890"
                                    class="gpa-control mt-1.5">
                                @error('phone')
                                    <p class="gpa-error mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Nama Usaha / Unit --}}
                        <div>
                            <label for="company_name" class="gpa-label">
                                {{ $role === 'ARMADA' ? 'Pangkalan / Home Base Armada' : ($role === 'KLIEN' ? 'Nama Usaha' : ($role === 'KOORDINATOR' ? 'Wilayah' : 'Instansi')) }} <span class="font-normal text-ink-subtle">(Opsional)</span>
                            </label>
                            <input id="company_name" name="company_name" type="text"
                                value="{{ old('company_name', $user->company_name ?? ($role === 'ARMADA' ? 'Sentra Logistik GPA Ciwidey' : ($role === 'KOORDINATOR' ? 'Sentra Panen Ciwidey & Lembang' : 'PT Kuliner Prima Nusantara'))) }}"
                                placeholder="{{ $role === 'ARMADA' ? 'Sentra Logistik GPA Ciwidey' : ($role === 'KOORDINATOR' ? 'Sentra Panen Ciwidey & Lembang' : 'PT Kuliner Prima Nusantara') }}"
                                class="gpa-control mt-1.5">
                            @error('company_name')
                                <p class="gpa-error mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Alamat Lengkap --}}
                        <div>
                            <label for="address" class="gpa-label">
                                Alamat Lengkap
                            </label>
                            <textarea id="address" name="address" rows="3"
                                placeholder="{{ $role === 'ARMADA' ? 'Jl. Ciwidey No. 12, Bandung' : ($role === 'KOORDINATOR' ? 'Posko Timbang Ciwidey, Bandung' : 'Jl. Lapangan Tembak No. 45, Ciracas, Jakarta Timur 13740') }}"
                                class="gpa-control mt-1.5 min-h-24 resize-y">{{ old('address', $user->address ?? ($role === 'ARMADA' ? 'Pangkalan Sentral Hub Bogor' : ($role === 'KOORDINATOR' ? 'Posko Lapangan Ciwidey' : 'Jl. Lapangan Tembak No. 45, Ciracas, Pasar Rebo, Jakarta Timur 13740'))) }}</textarea>
                            <p class="gpa-hint mt-1.5">
                                {{ $role === 'ARMADA' ? 'Alamat domisili operasional awak pengemudi armada.' : ($role === 'KOORDINATOR' ? 'Alamat domisili operasional koordinator lapangan.' : 'Alamat ini dijadikan lokasi default tujuan pengiriman pesanan AgroOrder GPA.') }}
                            </p>
                            @error('address')
                                <p class="gpa-error mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- BOX 02: PENGATURAN KATA SANDI (SECURITY) --}}
                <div class="gpa-card p-4 sm:p-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <x-gpa.icon name="lock" class="h-4 w-4 text-brand" />
                            <h2 class="gpa-label uppercase tracking-wider text-ink">
                                02. PENGATURAN KATA SANDI
                            </h2>
                        </div>
                        <span class="rounded bg-surface-pill px-2.5 py-1 gpa-micro-bold text-ink-body">
                            OPSIONAL
                        </span>
                    </div>

                    <div class="mt-4 space-y-4">
                        {{-- Kata Sandi Saat Ini --}}
                        <div x-data="{ show: false }">
                            <label for="current_password" class="gpa-label">
                                Kata Sandi Saat Ini
                            </label>
                            <div class="relative mt-1.5">
                                <input :type="show ? 'text' : 'password'" id="current_password" name="current_password"
                                    placeholder="••••••••••••"
                                    class="gpa-control pr-24 font-mono">
                                <button type="button" @click="show = !show"
                                    class="absolute inset-y-0 right-0 flex items-center px-3 gpa-meta text-ink-body transition-colors hover:text-brand">
                                    <span x-show="!show" class="flex items-center gap-1">
                                        <x-gpa.icon name="eye" class="h-4 w-4" />
                                        <span>Lihat</span>
                                    </span>
                                    <span x-show="show" x-cloak class="flex items-center gap-1 text-brand">
                                        <x-gpa.icon name="eye-off" class="h-4 w-4" />
                                        <span>Tutup</span>
                                    </span>
                                </button>
                            </div>
                            @error('current_password')
                                <p class="gpa-error mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Kata Sandi Baru & Konfirmasi Grid --}}
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div x-data="{ show: false }">
                                <label for="password" class="gpa-label">
                                    Kata Sandi Baru
                                </label>
                                <div class="relative mt-1.5">
                                    <input :type="show ? 'text' : 'password'" id="password" name="password" autocomplete="new-password"
                                        placeholder="Min. 8 karakter"
                                        class="gpa-control pr-20 font-mono">
                                    <button type="button" @click="show = !show"
                                        class="absolute inset-y-0 right-0 flex items-center px-3 gpa-meta text-ink-body transition-colors hover:text-brand">
                                        <span x-show="!show" class="flex items-center gap-1">
                                            <x-gpa.icon name="eye" class="h-4 w-4" />
                                            <span>Lihat</span>
                                        </span>
                                        <span x-show="show" x-cloak class="flex items-center gap-1 text-brand">
                                            <x-gpa.icon name="eye-off" class="h-4 w-4" />
                                            <span>Tutup</span>
                                        </span>
                                    </button>
                                </div>
                                @error('password')
                                    <p class="gpa-error mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div x-data="{ show: false }">
                                <label for="password_confirmation" class="gpa-label">
                                    Konfirmasi Kata Sandi Baru
                                </label>
                                <div class="relative mt-1.5">
                                    <input :type="show ? 'text' : 'password'" id="password_confirmation" name="password_confirmation" autocomplete="new-password"
                                        placeholder="Ulangi kata sandi baru"
                                        class="gpa-control pr-20 font-mono">
                                    <button type="button" @click="show = !show"
                                        class="absolute inset-y-0 right-0 flex items-center px-3 gpa-meta text-ink-body transition-colors hover:text-brand">
                                        <span x-show="!show" class="flex items-center gap-1">
                                            <x-gpa.icon name="eye" class="h-4 w-4" />
                                            <span>Lihat</span>
                                        </span>
                                        <span x-show="show" x-cloak class="flex items-center gap-1 text-brand">
                                            <x-gpa.icon name="eye-off" class="h-4 w-4" />
                                            <span>Tutup</span>
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ACTION BUTTON BAR --}}
                <div class="flex flex-col-reverse items-stretch justify-between gap-3 pt-2 sm:flex-row sm:items-center">
                    <button type="reset"
                        class="inline-flex h-9 items-center justify-center gap-2 rounded border border-line-soft bg-surface-pill px-4 gpa-meta-lg font-semibold text-ink-body transition-colors hover:border-line-board hover:bg-surface-disabled hover:text-ink">
                        <x-gpa.icon name="x" class="h-3.5 w-3.5" />
                        <span>Batal</span>
                    </button>

                    <button type="submit"
                        class="inline-flex h-9 items-center justify-center gap-2 rounded bg-ink px-5 gpa-meta-lg font-bold text-white transition-colors hover:bg-brand-deep">
                        <x-gpa.icon name="save" class="h-3.5 w-3.5 text-accent" />
                        <span>Simpan Perubahan Profil</span>
                    </button>
                </div>
            </div>

            {{-- RIGHT COLUMN: SIDEBAR METRICS & SUPPORT (COL-SPAN-4) --}}
            <div class="space-y-6 lg:col-span-4">
                @if ($role === 'ARMADA')
                    {{-- CARD: STATUS OPERASIONAL ARMADA --}}
                    <div class="gpa-card p-4 sm:p-5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <x-gpa.icon name="truck" class="h-4 w-4 text-brand" />
                                <h2 class="gpa-label uppercase tracking-wider text-ink">
                                    STATUS OPERASIONAL
                                </h2>
                            </div>
                            <span class="rounded bg-success-soft px-2 py-0.5 gpa-micro-bold text-success-deep">
                                AKTIF BERTUGAS
                            </span>
                        </div>

                        <div class="mt-4">
                            <p class="gpa-meta text-ink-quiet">Peran Pengguna:</p>
                            <p class="mt-0.5 text-sm font-bold text-ink">
                                Awak Supir Logistik GPA
                            </p>
                            <p class="mt-1 gpa-meta text-ink-quiet">
                                Pangkalan: <span class="text-ink font-semibold">Gudang Sentral Hub</span>
                            </p>
                        </div>

                        <div class="mt-5 space-y-3 border-t border-line-hair pt-4">
                            <div class="flex items-start justify-between gap-2">
                                <span class="gpa-meta text-ink-quiet">Lisensi Supir:</span>
                                <span class="text-right text-xs font-semibold text-ink">SIM B1 Umum</span>
                            </div>
                            <div class="flex items-start justify-between gap-2">
                                <span class="gpa-meta text-ink-quiet">Unit Kendaraan:</span>
                                <span class="text-right text-xs font-semibold text-ink">Truk Boks Angkut CDD</span>
                            </div>
                            <div class="flex items-start justify-between gap-2">
                                <span class="gpa-meta text-ink-quiet">Status Kelaikan:</span>
                                <span class="text-right text-xs font-semibold text-success-deep">Lolos Uji Kir &amp; Medis</span>
                            </div>
                            <div class="flex items-start justify-between gap-2">
                                <span class="gpa-meta text-ink-quiet">Dispatch Sentral:</span>
                                <span class="text-right text-xs font-semibold text-ink">Hub Bogor</span>
                            </div>
                        </div>
                    </div>
                @elseif ($role === 'DIREKTUR' || $role === 'SEKRETARIS' || $role === 'KOORDINATOR')
                    {{-- CARD: OTORITAS SISTEM INTERNAL --}}
                    <div class="gpa-card p-4 sm:p-5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <x-gpa.icon name="shield" class="h-4 w-4 text-brand" />
                                <h2 class="gpa-label uppercase tracking-wider text-ink">
                                    OTORITAS SISTEM
                                </h2>
                            </div>
                            <span class="rounded bg-surface-pill px-2 py-0.5 gpa-micro-bold text-ink">
                                INTERNAL GPA
                            </span>
                        </div>

                        <div class="mt-4">
                            <p class="gpa-meta text-ink-quiet">Tingkat Hak Akses:</p>
                            <p class="mt-0.5 text-sm font-bold text-ink">
                                {{ match($role) { 'DIREKTUR' => 'Dewan Direksi Eksekutif', 'SEKRETARIS' => 'Staf Administrasi Sekretariat', 'KOORDINATOR' => 'Koordinator Panen & QC Mutu', default => 'Internal Koperasi' } }}
                            </p>
                            <p class="mt-1 gpa-meta text-ink-quiet">
                                Divisi: <span class="text-ink font-semibold">{{ match($role) { 'DIREKTUR' => 'Manajemen & Tata Kelola', 'SEKRETARIS' => 'Operasional & Verifikasi', 'KOORDINATOR' => 'Panen, Sortir & Manajemen Stok', default => 'Operasional' } }}</span>
                            </p>
                        </div>

                        <div class="mt-5 space-y-3 border-t border-line-hair pt-4">
                            <div class="flex items-start justify-between gap-2">
                                <span class="gpa-meta text-ink-quiet">Entitas Bisnis:</span>
                                <span class="text-right text-xs font-semibold text-ink">Koperasi GPA</span>
                            </div>
                            <div class="flex items-start justify-between gap-2">
                                <span class="gpa-meta text-ink-quiet">Cakupan Wewenang:</span>
                                <span class="text-right text-xs font-semibold text-ink">{{ match($role) { 'DIREKTUR' => 'Penuh & Tata Kelola', 'SEKRETARIS' => 'Verifikasi & Logistik', 'KOORDINATOR' => 'Input Panen & Buffer Stok', default => 'Internal' } }}</span>
                            </div>
                            <div class="flex items-start justify-between gap-2">
                                <span class="gpa-meta text-ink-quiet">Status Kredensial:</span>
                                <span class="text-right text-xs font-semibold text-success-deep">Aktif &amp; Terverifikasi</span>
                            </div>
                        </div>
                    </div>
                @else
                    {{-- CARD: RINGKASAN KEMITRAAN KLIEN --}}
                    <div class="gpa-card p-4 sm:p-5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <x-gpa.icon name="shield" class="h-4 w-4 text-brand" />
                                <h2 class="gpa-label uppercase tracking-wider text-ink">
                                    RINGKASAN KEMITRAAN
                                </h2>
                            </div>
                            <span class="rounded px-2 py-0.5 gpa-micro-bold {{ $isB2b ? 'bg-ink text-accent' : 'bg-surface-pill text-ink' }}">
                                {{ $isB2b ? 'Mitra Kontrak' : 'Klien Reguler' }}
                            </span>
                        </div>

                        <div class="mt-4">
                            <p class="gpa-meta text-ink-quiet">Tipe Akun:</p>
                            <p class="mt-0.5 text-sm font-bold text-ink">
                                {{ $accountType }}
                            </p>
                            @if ($isB2b)
                                <p class="mt-1 gpa-meta text-ink-quiet">
                                    No. PKS: <span class="text-ink font-semibold">{{ $contractNumber }}</span>
                                </p>
                            @else
                                <p class="mt-1 gpa-meta text-ink-quiet">
                                    Metode Pembayaran: <span class="text-brand font-semibold">Spot Market (Bayar di Muka)</span>
                                </p>
                            @endif
                        </div>

                        @if ($isB2b)
                            <div class="mt-5 border-t border-line-hair pt-4">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="gpa-meta text-ink-quiet">Plafon Kredit:</span>
                                    <span class="font-mono font-bold text-ink">Rp {{ number_format($creditLimit, 0, ',', '.') }}</span>
                                </div>

                                {{-- Progress Bar Plafon --}}
                                <div class="mt-2.5 h-2 w-full overflow-hidden rounded-full bg-surface-pill">
                                    <div class="h-full rounded-full bg-brand transition-all" style="width: {{ 100 - $creditPercent }}%"></div>
                                </div>

                                <div class="mt-2 flex items-center justify-between text-xs">
                                    <span class="gpa-meta text-ink-quiet">Sisa Kuota:</span>
                                    <span class="font-mono font-bold text-ink">Rp {{ number_format($availableCredit, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        @else
                            <div class="mt-5 border-t border-line-hair pt-4">
                                <div class="rounded-lg border border-line-soft bg-surface-shell p-3.5">
                                    <p class="gpa-label text-ink">Fasilitas Kontrak B2B Belum Aktif</p>
                                    <p class="mt-1 gpa-body leading-relaxed text-ink-body">
                                        Fasilitas plafon kredit TOP Tempo 14–30 hari dan harga terkunci komoditas hanya berlaku untuk mitra kontrak yang telah disahkan Direktur GPA.
                                    </p>
                                    <a href="{{ route('klien.dashboard') }}"
                                        class="mt-3 flex min-h-9 items-center justify-center gap-2 rounded bg-ink px-4 py-2 gpa-meta-lg font-bold text-white transition-colors hover:bg-brand-deep">
                                        <span>Ajukan Kemitraan Kontrak B2B</span>
                                        <x-gpa.icon name="arrow-right" class="h-3.5 w-3.5 text-white" />
                                    </a>
                                </div>
                            </div>
                        @endif

                        <div class="mt-5 space-y-3 border-t border-line-hair pt-4">
                            <div class="flex items-start justify-between gap-2">
                                <span class="gpa-meta text-ink-quiet">Incoterms:</span>
                                <span class="text-right text-xs font-semibold text-ink">Franco Gudang Dapur</span>
                            </div>
                            <div class="flex items-start justify-between gap-2">
                                <span class="gpa-meta text-ink-quiet">Verifikasi Akun:</span>
                                <span class="text-right text-xs font-semibold text-ink">
                                    {{ $isB2b ? 'Terverifikasi (OTP & PKS Resmi)' : 'Terverifikasi (Email OTP)' }}
                                </span>
                            </div>
                            <div class="flex items-start justify-between gap-2">
                                <span class="gpa-meta text-ink-quiet">Layanan Bantuan:</span>
                                <span class="text-right text-xs font-semibold text-ink">Dedicated AM GPA</span>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- CARD: BUTUH BANTUAN PROFIL? --}}
                <div class="gpa-card p-4 sm:p-5">
                    <div class="flex items-center gap-2">
                        <x-gpa.icon name="headset" class="h-4 w-4 text-brand" />
                        <h2 class="gpa-section-title text-ink">
                            Butuh Bantuan Profil?
                        </h2>
                    </div>
                    <p class="mt-2 gpa-body leading-relaxed text-ink-body">
                        {{ $role === 'ARMADA' ? 'Pertanyaan terkait rute pengantaran atau surat tugas armada dapat dikoordinasikan langsung ke Dispatch Hub.' : ($role === 'KOORDINATOR' ? 'Pertanyaan terkait alokasi kuota panen atau QC mutu dapat dikoordinasikan dengan Sekretariat GPA.' : 'Perubahan data entitas resmi memerlukan peninjauan oleh tim administrasi AgroOrder GPA.') }}
                    </p>
                    <a href="{{ route('public.kontak') }}"
                        class="mt-4 inline-flex items-center gap-1.5 gpa-meta-lg font-bold text-brand hover:underline">
                        <span>Hubungi Layanan Bantuan GPA</span>
                        <x-gpa.icon name="arrow-right" class="h-3.5 w-3.5 text-ink" />
                    </a>
                </div>
            </div>
        </div>
    </form>

    {{-- FORM TERSEMBUNYI UNTUK VERIFIKASI EMAIL INSTAN LANGSUNG DARI PROFIL --}}
    <form id="direct-verify-email-form" method="POST" action="{{ route('profile.verify-email-now') }}" class="hidden">
        @csrf
    </form>

    {{-- BOTTOM AUDIT & COMPLIANCE BAR --}}
    <div class="mt-12 flex flex-col items-center justify-between gap-2 border-t border-line-hair pt-6 gpa-meta text-ink-quiet sm:flex-row">
        <div>
            AgroOrder GPA Enterprise Commerce | Identity: <span class="font-semibold text-ink">{{ $user->company_name ?? $user->name }}</span> ({{ $idBadge }})
        </div>
        <div class="flex items-center gap-3">
            <span>Sesi Terenkripsi TLS 1.3</span>
            <span class="rounded bg-surface-pill px-1.5 py-0.5 gpa-micro-bold text-ink">
                ISO 27001 COMPLIANT
            </span>
        </div>
    </div>
</div>
@endsection
