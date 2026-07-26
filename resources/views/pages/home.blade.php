@php
    $regions = [
        'Europe' => 'United Kingdom, Germany, France, Italy, Spain, Netherlands',
        'North America' => 'United States, Canada, Mexico',
        'Middle East' => 'United Arab Emirates, Saudi Arabia, Turkey',
        'Asia-Pacific' => 'Japan, South Korea, Australia, Singapore',
        'South Asia' => 'India, Bangladesh, Sri Lanka',
        'Latin America' => 'Brazil, Colombia, Chile',
    ];

    $highlights = [
        [
            'icon' => 'globe-alt',
            'title' => 'Seamless Global Logistics',
            'body' => 'Export documentation, consolidation and sea or air freight handled in-house, tracked until the shipment clears at your port.',
        ],
        [
            'icon' => 'shield-check',
            'title' => 'Unrivalled Quality Control',
            'body' => 'In-house lab testing plus pre-production, during-production and final random inspection at AQL 2.5 before anything ships.',
        ],
        [
            'icon' => 'sparkles',
            'title' => 'Custom Fabric Development',
            'body' => 'Bespoke constructions, colourways and finishes developed with our mill partners from your reference or technical sheet.',
        ],
    ];
@endphp

<x-layouts.app
    :description="$settings->hero_subheading ?? 'Fabric sourcing from China for international B2B buyers.'">

    {{-- Hero --}}
    <section class="relative overflow-hidden bg-navy-900">
        <div class="absolute inset-0" aria-hidden="true">
            <img src="{{ asset('storage/fabrics/swatch-1.jpg') }}" alt=""
                 class="h-full w-full object-cover opacity-30">
            <div class="absolute inset-0 bg-linear-to-r from-navy-950 via-navy-950/85 to-navy-900/60"></div>
        </div>

        <div class="relative mx-auto max-w-7xl px-4 py-24 sm:px-6 lg:px-8 lg:py-32">
            @if ($settings->hero_eyebrow)
                <p class="text-xs font-semibold tracking-[0.2em] text-gold-300 uppercase">
                    {{ $settings->hero_eyebrow }}
                </p>
            @endif

            <h1 class="mt-5 max-w-3xl font-serif text-4xl font-semibold tracking-tight text-white sm:text-5xl lg:text-6xl">
                {{ $settings->hero_heading ?? 'Your Renowned Partner in Premium Global Fabric Sourcing' }}
            </h1>

            @if ($settings->hero_subheading)
                <p class="mt-6 max-w-2xl text-lg leading-relaxed text-white/75">
                    {{ $settings->hero_subheading }}
                </p>
            @endif

            <div class="mt-10 flex flex-wrap gap-4">
                <x-ui.button :href="route('fabrics.index')" size="lg">Explore Our Showroom</x-ui.button>
                <x-ui.button :href="route('contact')" variant="secondary" size="lg">Request a Quote</x-ui.button>
            </div>
        </div>
    </section>

    {{-- Who We Are --}}
    <section class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <p class="text-center text-xs font-semibold tracking-[0.2em] text-gold-500 uppercase">Who We Are</p>

            <div class="mt-12 grid items-center gap-12 lg:grid-cols-2">
                <div class="relative">
                    <img src="{{ asset('storage/fabrics/swatch-13.jpg') }}"
                         alt="Woven fabric from the Shaoxing Golden Moon range"
                         class="aspect-4/3 w-full object-cover">
                    <div class="absolute -bottom-4 -right-4 hidden h-24 w-24 border-4 border-gold-500 lg:block"
                         aria-hidden="true"></div>
                </div>

                <div>
                    <h2 class="font-serif text-3xl font-semibold tracking-tight text-navy-900 sm:text-4xl">
                        {{ $settings->about_heading ?? 'A Decade of Expertise, Built on Trust' }}
                    </h2>

                    @if ($settings->about_intro)
                        <p class="mt-5 text-base leading-relaxed text-navy-700">
                            {{ $settings->about_intro }}
                        </p>
                    @endif

                    <div class="mt-10 grid gap-8 sm:grid-cols-3">
                        @if ($settings->years_experience)
                            <x-ui.stat-tile :value="$settings->years_experience . '+'" label="Years Experience">
                                <x-slot:icon>
                                    <x-ui.icon name="clock" class="h-6 w-6" />
                                </x-slot:icon>
                            </x-ui.stat-tile>
                        @endif

                        @if ($settings->countries_served)
                            <x-ui.stat-tile :value="$settings->countries_served . '+'" label="Countries Served">
                                <x-slot:icon>
                                    <x-ui.icon name="globe-alt" class="h-6 w-6" />
                                </x-slot:icon>
                            </x-ui.stat-tile>
                        @endif

                        @if ($settings->annual_volume)
                            <x-ui.stat-tile :value="$settings->annual_volume" label="Shipped Annually">
                                <x-slot:icon>
                                    <x-ui.icon name="truck" class="h-6 w-6" />
                                </x-slot:icon>
                            </x-ui.stat-tile>
                        @endif
                    </div>

                    <x-ui.button :href="route('about')" variant="outline" class="mt-10">
                        More About Us
                    </x-ui.button>
                </div>
            </div>
        </div>
    </section>

    {{-- Fabric Showroom --}}
    @if ($featuredFabrics->isNotEmpty())
        <section class="bg-cream-100 py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <x-ui.section-heading
                    title="Fabric Showroom"
                    subtitle="A small selection from the range. Every quality is available as a free sample before you commit to bulk." />

                <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($featuredFabrics as $fabric)
                        <x-fabric.card
                            :name="$fabric->name"
                            :specs="$fabric->specSummary()"
                            :image="$fabric->primaryImage?->url()"
                            :href="route('fabrics.show', $fabric)">
                            <x-ui.button :href="route('fabrics.show', $fabric)" size="sm" class="w-full">
                                View Details
                            </x-ui.button>
                        </x-fabric.card>
                    @endforeach
                </div>

                <div class="mt-12 text-center">
                    <x-ui.button :href="route('fabrics.index')" size="lg">View Full Catalogue</x-ui.button>
                </div>
            </div>
        </section>
    @endif

    {{-- Global Presence --}}
    <section class="bg-navy-900 py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-ui.section-heading
                tone="light"
                title="Our Global Reach, Your Local Partner"
                :subtitle="$settings->countries_served
                    ? 'We ship to buyers in more than ' . $settings->countries_served . ' countries, quoting in your currency and shipping on your terms.'
                    : 'We ship to buyers worldwide, quoting in your currency and shipping on your terms.'" />

            <div class="mt-14 grid gap-x-10 gap-y-8 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($regions as $region => $markets)
                    <div class="border-l-2 border-gold-500 pl-5">
                        <h3 class="font-serif text-lg font-semibold text-gold-300">{{ $region }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-white/65">{{ $markets }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Key Service Highlights --}}
    <section class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-ui.section-heading title="Key Service Highlights" />

            <div class="mt-14 grid gap-10 lg:grid-cols-3">
                @foreach ($highlights as $highlight)
                    <div class="text-center">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-gold-500/15 text-gold-600">
                            <x-ui.icon :name="$highlight['icon']" class="h-8 w-8" />
                        </div>

                        <h3 class="mt-5 font-serif text-xl font-semibold text-navy-900">{{ $highlight['title'] }}</h3>
                        <p class="mx-auto mt-3 max-w-sm text-sm leading-relaxed text-navy-700">{{ $highlight['body'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <x-ui.cta-band />
</x-layouts.app>
