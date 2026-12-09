@props([
    'name',
    'size' => 'md',
])

@php
    $sizes = [
        'xs' => 'h-3.5 w-3.5',
        'sm' => 'h-4 w-4',
        'md' => 'h-5 w-5',
        'lg' => 'h-6 w-6',
        'xl' => 'h-8 w-8',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
@endphp

<svg {{ $attributes->merge(['class' => "hf-icon $sizeClass", 'aria-hidden' => 'true']) }} fill="none"
    stroke="currentColor">
    <use href="#hf-{{ $name }}"></use>
</svg>
