@props([
    'padding' => 'md',
])

@php
    $paddings = [
        'none' => '',
        'sm' => 'p-4',
        'md' => 'p-5 sm:p-6',
        'lg' => 'p-6 sm:p-8',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'hf-card ' . ($paddings[$padding] ?? $paddings['md'])]) }}>
    {{ $slot }}
</div>
