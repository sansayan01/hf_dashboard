@props([
    'label',
    'value',
    'icon' => 'chart-bar',
    'tone' => 'accent',
    'hint' => null,
    'hintId' => null,
    'href' => null,
    'valueId' => null,
    'bar' => null,
    'barId' => null,
])

@php
    $tones = [
        'accent' => 'bg-gradient-to-br from-indigo-500 to-violet-600 text-white shadow-md shadow-indigo-500/30',
        'ok' => 'bg-gradient-to-br from-emerald-500 to-teal-600 text-white shadow-md shadow-emerald-500/30',
        'warn' => 'bg-gradient-to-br from-amber-500 to-orange-500 text-white shadow-md shadow-amber-500/30',
        'bad' => 'bg-gradient-to-br from-rose-500 to-red-600 text-white shadow-md shadow-rose-500/30',
        'info' => 'bg-gradient-to-br from-sky-500 to-blue-600 text-white shadow-md shadow-sky-500/30',
        'gold' => 'bg-gradient-to-br from-amber-400 to-yellow-600 text-white shadow-md shadow-amber-500/30',
    ];
    $bars = [
        'accent' => 'bg-indigo-500',
        'ok' => 'bg-emerald-500',
        'warn' => 'bg-amber-500',
        'bad' => 'bg-rose-500',
        'info' => 'bg-sky-500',
        'gold' => 'bg-amber-500',
    ];
    $toneClass = $tones[$tone] ?? $tones['accent'];
    $barClass = $bars[$tone] ?? $bars['accent'];
    $tag = $href ? 'a' : 'div';
@endphp

<{{ $tag }} @if($href) href="{{ $href }}" @endif
    {{ $attributes->merge(['class' => 'hf-card group flex flex-col gap-3 p-4 transition-[transform,box-shadow] duration-200 hover:-translate-y-0.5 hover:shadow-hf-lg sm:p-5']) }}>
    <span class="flex items-start justify-between gap-2">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl sm:h-11 sm:w-11 {{ $toneClass }}">
            <x-icon :name="$icon" size="md" />
        </span>
        @if ($href)
            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-surface-2 text-muted transition group-hover:translate-x-0.5 group-hover:text-accent">
                <x-icon name="chevron-right" size="xs" />
            </span>
        @endif
    </span>
    <span class="min-w-0">
        <span class="block truncate text-[10px] font-bold uppercase tracking-[0.11em] text-muted sm:text-[11px]">{{ $label }}</span>
        <span id="{{ $valueId }}" class="hf-num mt-1.5 block font-display text-[26px] font-bold leading-none tracking-tight text-ink sm:text-[32px]">{{ $value }}</span>
        @if ($hint)
            <span @if($hintId) id="{{ $hintId }}" @endif class="mt-2 block truncate text-[11px] font-medium text-muted">{{ $hint }}</span>
        @endif
        @if ($bar !== null)
            <span class="mt-2.5 block h-1.5 overflow-hidden rounded-full bg-surface-2">
                <span @if($barId) id="{{ $barId }}" @endif class="block h-full rounded-full transition-all duration-500 {{ $barClass }}"
                    style="width: {{ max(0, min(100, (float) $bar)) }}%"></span>
            </span>
        @endif
    </span>
</{{ $tag }}>
