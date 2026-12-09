@props([
    'icon' => 'users',
    'title',
    'description' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center px-6 py-14 text-center']) }}>
    <span class="flex h-14 w-14 items-center justify-center rounded-[18px] bg-gradient-to-br from-indigo-500/15 to-violet-500/10 text-accent ring-1 ring-accent/10">
        <x-icon :name="$icon" size="lg" />
    </span>
    <h3 class="mt-4 font-display text-base font-bold text-ink">{{ $title }}</h3>
    @if ($description)
        <p class="mt-1 max-w-xs text-xs leading-relaxed text-muted">{{ $description }}</p>
    @endif
    @isset($action)
        <div class="mt-5">{{ $action }}</div>
    @endisset
</div>
