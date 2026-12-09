@props([
    'tone' => 'neutral',
    'dot' => false,
])

@php
    $tones = [
        'neutral' => 'bg-surface-2 text-muted border-line',
        'accent' => 'bg-accent/10 text-accent border-accent/15',
        'ok' => 'bg-ok-soft text-ok border-ok/15',
        'warn' => 'bg-warn-soft text-warn border-warn/15',
        'bad' => 'bg-bad-soft text-bad border-bad/15',
        'info' => 'bg-info-soft text-info border-info/15',
        'gold' => 'bg-gold/10 text-gold border-gold/20',
    ];
    $dots = [
        'neutral' => 'bg-muted',
        'accent' => 'bg-accent',
        'ok' => 'bg-ok',
        'warn' => 'bg-warn',
        'bad' => 'bg-bad',
        'info' => 'bg-info',
        'gold' => 'bg-gold',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full border px-2.5 py-[5px] text-[10px] font-extrabold uppercase tracking-[0.07em] shadow-sm ' . ($tones[$tone] ?? $tones['neutral'])]) }}>
    @if ($dot)
        <span class="h-1.5 w-1.5 rounded-full {{ $dots[$tone] ?? $dots['neutral'] }}"></span>
    @endif
    {{ $slot }}
</span>
