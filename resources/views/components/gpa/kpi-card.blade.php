@props([
    'label',
    'icon' => 'info',
    'accent' => false,
])

{{-- Kartu KPI dengan struktur internal yang seragam: label + ikon, angka utama,
     keterangan, lalu indikator pendukung di bagian bawah. --}}
<article {{ $attributes->merge(['class' => 'gpa-card flex h-full min-w-0 flex-col gap-4 rounded-2xl p-5 shadow-sub sm:gap-5 sm:p-6']) }}>
    <div class="flex items-start justify-between gap-3">
        <h2 class="min-w-0 text-[11px] font-semibold uppercase leading-4 tracking-[0.08em] text-ink-muted sm:text-xs">
            {{ $label }}
        </h2>
        <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-surface-muted text-ink-subtle">
            <x-gpa.icon :name="$icon" class="h-[17px] w-[17px]" />
        </span>
    </div>

    <div class="flex min-w-0 flex-col gap-1.5">
        <div class="min-w-0 break-words text-[28px] font-bold leading-9 tracking-[-0.02em] {{ $accent ? 'text-success-deep' : 'text-ink' }} sm:text-[30px]">
            {{ $figure }}
        </div>
        <p class="text-xs leading-5 text-ink-body sm:text-[13px]">
            {{ $description }}
        </p>
    </div>

    @if (isset($progress))
        <div class="mt-auto border-t border-line-faint pt-3">
            {{ $progress }}
        </div>
    @elseif (isset($footer))
        <div class="mt-auto border-t border-line-faint pt-3">
            {{ $footer }}
        </div>
    @endif
</article>
