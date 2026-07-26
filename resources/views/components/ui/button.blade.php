@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
])

@php
    $sizes = [
        'sm' => 'px-4 py-2 text-xs',
        'md' => 'px-6 py-3 text-sm',
        'lg' => 'px-8 py-4 text-base',
    ];

    $variants = [
        // Gold fill uses navy text: white on gold-500 fails contrast.
        'primary' => 'bg-gold-500 text-navy-950 hover:bg-gold-300',
        // Outlined for dark backgrounds.
        'secondary' => 'border border-gold-500 text-gold-300 hover:bg-gold-500 hover:text-navy-950',
        // Outlined for light backgrounds.
        'outline' => 'border border-gold-500 text-gold-700 hover:bg-gold-500 hover:text-navy-950',
        'light' => 'bg-white text-navy-900 hover:bg-cream-100',
    ];

    $classes = implode(' ', [
        'inline-flex items-center justify-center gap-2 font-semibold tracking-wide uppercase transition-colors',
        'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold-300',
        'disabled:cursor-not-allowed disabled:opacity-60',
        $sizes[$size] ?? $sizes['md'],
        $variants[$variant] ?? $variants['primary'],
    ]);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->class($classes)->merge(['type' => 'button']) }}>{{ $slot }}</button>
@endif
