{{--
    Temporary marker for Stage 3 review so unbuilt page bodies are obvious
    rather than looking like broken layout. Removed as each page is built.
--}}
@props(['stage' => '4'])

<div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
    <div class="border border-dashed border-gold-500/50 bg-cream-100 p-8 text-center">
        <p class="font-serif text-lg font-semibold text-navy-900">Scaffold placeholder</p>

        <p class="mx-auto mt-2 max-w-2xl text-sm leading-relaxed text-navy-700">
            {{ $slot }}
        </p>

        <p class="mt-3 text-xs tracking-wide text-navy-700/70 uppercase">Lands in stage {{ $stage }}</p>
    </div>
</div>
