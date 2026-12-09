@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
    'icon' => null,
    'iconRight' => null,
    'block' => false,
])

@php
    $base = 'inline-flex items-center justify-center gap-2 font-semibold whitespace-nowrap transition-all duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent/30 focus-visible:ring-offset-2 focus-visible:ring-offset-surface disabled:opacity-50 disabled:pointer-events-none';

    $variants = [
        'primary' => 'bg-accent text-white shadow-sm hover:bg-accent/90 active:bg-accent',
        'secondary' => 'bg-surface text-ink border border-line hover:bg-surface-2 active:bg-surface-2',
        'soft' => 'bg-accent/10 text-accent hover:bg-accent/15',
        'ghost' => 'text-muted hover:bg-surface-2 hover:text-ink',
        'outline' => 'border border-line bg-transparent text-ink hover:bg-surface-2',
        'danger' => 'bg-bad text-white shadow-sm hover:bg-bad/90',
        'danger-soft' => 'bg-bad-soft text-bad hover:bg-bad/10',
        'gold' => 'bg-gold text-brand shadow-sm hover:bg-gold/90',
    ];

    $sizes = [
        'sm' => 'h-9 px-3 text-xs rounded-[10px]',
        'md' => 'h-11 px-4 text-sm rounded-xl',
        'lg' => 'h-12 px-5 text-sm rounded-xl',
        'icon' => 'h-10 w-10 rounded-xl',
        'icon-sm' => 'h-9 w-9 rounded-[10px]',
    ];

    $classes = trim(
        $base . ' ' .
        ($variants[$variant] ?? $variants['primary']) . ' ' .
        ($sizes[$size] ?? $sizes['md']) . ' ' .
        ($block ? 'w-full' : '')
    );
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)
            <x-icon :name="$icon" size="sm" />
        @endif
        {{ $slot }}
        @if ($iconRight)
            <x-icon :name="$iconRight" size="sm" />
        @endif
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)
            <x-icon :name="$icon" size="sm" />
        @endif
        {{ $slot }}
        @if ($iconRight)
            <x-icon :name="$iconRight" size="sm" />
        @endif
    </button>
@endif
