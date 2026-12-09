@props([
    'label',
    'value',
    'icon' => 'chart-bar',
    'tone' => 'accent',
    'hint' => null,
    'href' => null,
    'valueId' => null,
])

@php
    $tones = [
        'accent' => 'bg-accent/10 text-accent',
        'ok' => 'bg-ok-soft text-ok',
        'warn' => 'bg-warn-soft text-warn',
        'bad' => 'bg-bad-soft text-bad',
        'info' => 'bg-info-soft text-info',
        'gold' => 'bg-gold/10 text-gold',
    ];
    $toneClass = $tones[$tone] ?? $tones['accent'];
    $tag = $href ? 'a' : 'div';
@endphp

<{{ $tag }} @if($href) href="{{ $href }}" @endif
    {{ $attributes->merge(['class' => 'hf-card group flex items-start gap-3 p-4 sm:gap-4 sm:p-5 transition-all duration-150 hover:-translate-y-0.5 hover:shadow-hf-md']) }}>
    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl sm:h-11 sm:w-11 {{ $toneClass }}">
        <x-icon :name="$icon" size="md" />
    </span>
    <span class="min-w-0">
        <span class="block truncate text-[10px] font-bold uppercase tracking-[0.09em] text-muted sm:text-[11px]">{{ $label }}</span>
        <span id="{{ $valueId }}" class="hf-num mt-1 block text-2xl font-bold leading-none tracking-tight text-ink sm:text-[28px]">{{ $value }}</span>
        @if ($hint)
            <span class="mt-1.5 block text-[11px] font-medium text-muted">{{ $hint }}</span>
        @endif
    </span>
</{{ $tag }}>
