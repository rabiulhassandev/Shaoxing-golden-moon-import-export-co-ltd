@props([
    'title',
    'subtitle' => null,
    'align' => 'center',
    'tone' => 'dark',
    'as' => 'h2',
])

@php
    $titleTone = $tone === 'light' ? 'text-gold-300' : 'text-navy-900';
    $subtitleTone = $tone === 'light' ? 'text-white/70' : 'text-navy-700';
    $alignment = $align === 'left' ? 'text-left' : 'text-center mx-auto';
@endphp

<div {{ $attributes->class(['max-w-3xl', $alignment]) }}>
    <{{ $as }} class="font-serif text-3xl font-semibold tracking-tight sm:text-4xl {{ $titleTone }}">
        {{ $title }}
    </{{ $as }}>

    @if ($subtitle)
        <p class="mt-4 text-base leading-relaxed {{ $subtitleTone }}">
            {{ $subtitle }}
        </p>
    @endif

    {{ $slot }}
</div>
