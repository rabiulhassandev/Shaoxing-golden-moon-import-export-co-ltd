@php
    $primaryLinks = [
        ['label' => 'Home', 'route' => 'home'],
        ['label' => 'About Us', 'route' => 'about'],
        ['label' => 'Fabric Showroom', 'route' => 'fabrics.index'],
    ];

    $serviceLinks = [
        ['label' => 'Sourcing Process', 'route' => 'sourcing-process'],
        ['label' => 'Quality & Compliance', 'route' => 'quality'],
    ];

    $trailingLinks = [
        ['label' => 'News', 'route' => 'news.index'],
        ['label' => 'Contact', 'route' => 'contact'],
    ];

    $servicesActive = collect($serviceLinks)->contains(fn (array $link): bool => request()->routeIs($link['route']));
    $mobileLinks = [...$primaryLinks, ...$serviceLinks, ...$trailingLinks];
@endphp

<header class="sticky top-0 z-50 bg-navy-900 shadow-lg shadow-navy-950/25" x-data="{ mobileOpen: false }">
    <div class="mx-auto flex h-20 max-w-7xl items-center gap-6 px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}"
           class="flex shrink-0 items-center gap-3 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-gold-300">
            <x-site.logo-mark class="h-10 w-10 shrink-0 text-gold-500" />

            <span class="font-serif text-sm leading-tight font-semibold text-white">
                {{ $settings->company_name ?? config('app.name') }}
                <span class="block text-[0.7rem] font-normal tracking-wide text-gold-300">
                    Import &amp; Export Co., Ltd.
                </span>
            </span>
        </a>

        <nav class="ml-auto hidden items-center xl:flex" aria-label="Main navigation">
            @foreach ($primaryLinks as $link)
                <x-site.nav-link :href="route($link['route'])" :active="request()->routeIs($link['route'])">
                    {{ $link['label'] }}
                </x-site.nav-link>
            @endforeach

            <div class="relative" x-data="{ open: false }" @keydown.escape="open = false" @focusout="if (! $el.contains($event.relatedTarget)) open = false">
                <button type="button"
                        @click="open = ! open"
                        :aria-expanded="open ? 'true' : 'false'"
                        @class([
                            'flex items-center gap-1.5 px-4 py-2 text-sm font-medium tracking-wide transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold-300',
                            'bg-gold-500 text-navy-950' => $servicesActive,
                            'text-white/85 hover:bg-navy-800 hover:text-white' => ! $servicesActive,
                        ])>
                    Services
                    <svg class="h-3.5 w-3.5 transition-transform" :class="open && 'rotate-180'"
                         viewBox="0 0 12 12" fill="none" aria-hidden="true">
                        <path d="M2.5 4.5 6 8l3.5-3.5" stroke="currentColor" stroke-width="1.5"
                              stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>

                <div x-show="open" x-cloak x-transition.origin.top
                     class="absolute top-full left-0 min-w-60 border-t-2 border-gold-500 bg-navy-800 py-2 shadow-xl shadow-navy-950/40">
                    @foreach ($serviceLinks as $link)
                        <a href="{{ route($link['route']) }}"
                           @class([
                               'block px-5 py-2.5 text-sm transition-colors',
                               'text-gold-300' => request()->routeIs($link['route']),
                               'text-white/85 hover:bg-navy-700 hover:text-white' => ! request()->routeIs($link['route']),
                           ])>
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            @foreach ($trailingLinks as $link)
                <x-site.nav-link :href="route($link['route'])" :active="request()->routeIs($link['route'])">
                    {{ $link['label'] }}
                </x-site.nav-link>
            @endforeach
        </nav>

        <div class="ml-auto flex items-center gap-3 xl:ml-0">
            <a href="{{ route('fabrics.index') }}#catalog-search"
               class="hidden p-2 text-white/85 transition-colors hover:text-gold-300 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold-300 sm:block"
               aria-label="Search the fabric catalog">
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <circle cx="9" cy="9" r="5.5" stroke="currentColor" stroke-width="1.6" />
                    <path d="m13.5 13.5 3 3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                </svg>
            </a>

            <livewire:quote-basket-badge />

            <x-ui.button :href="route('contact')" size="sm" class="hidden lg:inline-flex">
                Request a Quote
            </x-ui.button>

            <button type="button"
                    @click="mobileOpen = ! mobileOpen"
                    :aria-expanded="mobileOpen ? 'true' : 'false'"
                    class="p-2 text-white transition-colors hover:text-gold-300 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold-300 xl:hidden"
                    aria-label="Toggle navigation menu">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path x-show="! mobileOpen" d="M4 7h16M4 12h16M4 17h16" stroke="currentColor"
                          stroke-width="1.8" stroke-linecap="round" />
                    <path x-show="mobileOpen" x-cloak d="M6 6l12 12M18 6 6 18" stroke="currentColor"
                          stroke-width="1.8" stroke-linecap="round" />
                </svg>
            </button>
        </div>
    </div>

    <div x-show="mobileOpen" x-cloak x-transition.origin.top
         class="border-t border-navy-700 bg-navy-900 xl:hidden">
        <nav class="mx-auto max-w-7xl px-4 py-4 sm:px-6" aria-label="Mobile navigation">
            @foreach ($mobileLinks as $link)
                <a href="{{ route($link['route']) }}"
                   @class([
                       'block border-b border-navy-800 py-3 text-sm font-medium last:border-0',
                       'text-gold-300' => request()->routeIs($link['route']),
                       'text-white/85' => ! request()->routeIs($link['route']),
                   ])>
                    {{ $link['label'] }}
                </a>
            @endforeach

            <x-ui.button :href="route('contact')" class="mt-4 w-full">
                Request a Quote
            </x-ui.button>
        </nav>
    </div>
</header>
