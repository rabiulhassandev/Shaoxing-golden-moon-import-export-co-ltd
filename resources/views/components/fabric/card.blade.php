@props([
    'name',
    'specs' => null,
    'image' => null,
    'href' => null,
    'tone' => 'light',
])

@php
    $shell = $tone === 'dark'
        ? 'border-navy-700 bg-navy-800'
        : 'border-navy-900/10 bg-white';

    $nameTone = $tone === 'dark' ? 'text-white' : 'text-navy-900';
    $specsTone = $tone === 'dark' ? 'text-white/60' : 'text-navy-700/80';
@endphp

<article {{ $attributes->class(['group flex flex-col border transition-colors hover:border-gold-500', $shell]) }}>
    <div class="relative aspect-4/3 overflow-hidden bg-navy-950/10">
        <a href="{{ $href }}" class="block h-full w-full" tabindex="-1" aria-hidden="true">
            @if ($image)
                <img src="{{ $image }}" alt=""
                     class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                     loading="lazy">
            @endif
        </a>

        @isset($overlay)
            {{-- Revealed on hover, and on keyboard focus so it stays reachable. --}}
            <div class="absolute inset-0 flex items-center justify-center bg-navy-950/55 opacity-0 transition-opacity group-hover:opacity-100 focus-within:opacity-100">
                {{ $overlay }}
            </div>
        @endisset
    </div>

    <div class="flex flex-1 flex-col gap-3 p-4">
        <div class="flex-1">
            <h3 class="font-serif text-base font-semibold {{ $nameTone }}">
                <a href="{{ $href }}" class="focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold-300">
                    {{ $name }}
                </a>
            </h3>

            @if ($specs)
                <p class="mt-1 text-xs leading-relaxed {{ $specsTone }}">{{ $specs }}</p>
            @endif
        </div>

        {{ $slot }}
    </div>
</article>
