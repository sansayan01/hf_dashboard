@props([
    'name' => null,
    'src' => null,
    'size' => 'md',
    'ring' => false,
])

@php
    $sizes = [
        'xs' => 'h-7 w-7 text-[10px]',
        'sm' => 'h-9 w-9 text-xs',
        'md' => 'h-10 w-10 text-sm',
        'lg' => 'h-12 w-12 text-base',
        'xl' => 'h-16 w-16 text-xl',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
    $cleanName = trim((string) $name);
    $parts = $cleanName === '' ? [] : preg_split('/\s+/', $cleanName);
    $initials = '';
    foreach (array_slice($parts, 0, 2) as $part) {
        $initials .= mb_strtoupper(mb_substr($part, 0, 1));
    }
    $initials = $initials !== '' ? $initials : 'U';
@endphp

<span {{ $attributes->merge(['class' => "relative inline-flex shrink-0 items-center justify-center overflow-hidden rounded-full bg-gradient-to-br from-indigo-500 to-violet-600 font-bold text-white shadow-sm $sizeClass " . ($ring ? 'ring-2 ring-surface shadow-md' : '')]) }}>
    @if ($src)
        <img src="{{ $src }}" alt="{{ $name ?? 'Avatar' }}" class="h-full w-full object-cover" loading="lazy">
    @else
        {{ $initials }}
    @endif
</span>
