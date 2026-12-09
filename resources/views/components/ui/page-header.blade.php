@props([
    'title',
    'subtitle' => null,
    'eyebrow' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between']) }}>
    <div class="min-w-0">
        @if ($eyebrow)
            <p class="mb-1.5 text-[11px] font-bold uppercase tracking-[0.12em] text-accent">{{ $eyebrow }}</p>
        @endif
        <h1 class="font-display text-[26px] font-bold leading-tight tracking-tight text-ink sm:text-[30px]">
            {{ $title }}
        </h1>
        @if ($subtitle)
            <p class="mt-1.5 max-w-2xl text-[13px] leading-relaxed text-muted sm:text-sm">{{ $subtitle }}</p>
        @endif
        @isset($meta)
            <div class="mt-3 flex flex-wrap items-center gap-2">{{ $meta }}</div>
        @endisset
    </div>

    @isset($actions)
        <div class="flex flex-wrap items-center gap-2 sm:justify-end">{{ $actions }}</div>
    @endisset
</div>
