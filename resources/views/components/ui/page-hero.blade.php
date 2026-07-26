@props([
    'title',
    'intro' => null,
    'breadcrumbs' => [],
    'image' => null,
])

<section {{ $attributes->class('relative overflow-hidden bg-navy-900') }}>
    @if ($image)
        <img src="{{ $image }}" alt=""
             class="absolute inset-0 h-full w-full object-cover opacity-25" aria-hidden="true">
        <div class="absolute inset-0 bg-gradient-to-b from-navy-950/70 to-navy-900" aria-hidden="true"></div>
    @endif

    <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
        @if ($breadcrumbs)
            <x-ui.breadcrumbs :items="$breadcrumbs" class="mb-6" />
        @endif

        <h1 class="max-w-4xl font-serif text-3xl font-semibold tracking-tight text-white sm:text-4xl lg:text-5xl">
            {{ $title }}
        </h1>

        @if ($intro)
            <p class="mt-5 max-w-3xl text-base leading-relaxed text-white/75">
                {{ $intro }}
            </p>
        @endif

        {{ $slot }}
    </div>
</section>
