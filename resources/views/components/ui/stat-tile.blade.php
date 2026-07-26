@props([
    'value',
    'label',
    'tone' => 'dark',
])

@php
    $valueTone = $tone === 'light' ? 'text-white' : 'text-navy-900';
    $labelTone = $tone === 'light' ? 'text-white/70' : 'text-navy-700';
@endphp

<div {{ $attributes->class('text-center') }}>
    @if (isset($icon))
        <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-gold-500/15 text-gold-500">
            {{ $icon }}
        </div>
    @endif

    <p class="font-serif text-3xl font-semibold {{ $valueTone }}">{{ $value }}</p>
    <p class="mt-1 text-sm leading-snug {{ $labelTone }}">{{ $label }}</p>
</div>
