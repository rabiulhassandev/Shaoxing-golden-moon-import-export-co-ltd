<x-layouts.app
    title="About Us"
    :description="$settings->about_intro ?? 'A fabric sourcing partner bridging Chinese textile manufacturing and global fashion.'">

    <x-ui.page-hero
        title="Our Legacy in Textiles"
        :intro="$settings->tagline"
        :breadcrumbs="[['label' => 'About Us']]"
        image="{{ asset('storage/fabrics/swatch-7.jpg') }}" />

    {{-- Our Story --}}
    <section class="bg-navy-900 py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-12 lg:grid-cols-2 lg:gap-16">
                <div>
                    <img src="{{ asset('storage/fabrics/swatch-13.jpg') }}"
                         alt="Fabric from the Shaoxing Golden Moon range"
                         class="aspect-4/3 w-full object-cover">

                    <div class="mt-8 grid gap-6 sm:grid-cols-3">
                        @if ($settings->years_experience)
                            <x-ui.stat-tile tone="light" :value="$settings->years_experience . '+'" label="Years Experience" />
                        @endif

                        @if ($settings->countries_served)
                            <x-ui.stat-tile tone="light" :value="$settings->countries_served . '+'" label="Countries Served" />
                        @endif

                        @if ($settings->clients_served)
                            <x-ui.stat-tile tone="light" :value="number_format($settings->clients_served) . '+'" label="Clients Served" />
                        @endif
                    </div>
                </div>

                <div>
                    <h2 class="font-serif text-3xl font-semibold tracking-tight text-gold-300 sm:text-4xl">
                        {{ $settings->about_heading ?? 'Our Story' }}
                    </h2>

                    @if ($settings->about_intro)
                        <p class="mt-5 text-base leading-relaxed text-white/75">{{ $settings->about_intro }}</p>
                    @endif

                    <div class="mt-8 grid gap-5 sm:grid-cols-2">
                        @if ($settings->mission)
                            <div class="border border-navy-700 bg-navy-800 p-6">
                                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gold-500/15 text-gold-300">
                                    <x-ui.icon name="flag" class="h-5 w-5" />
                                </div>

                                <h3 class="mt-4 font-serif text-lg font-semibold text-gold-300">Mission</h3>
                                <p class="mt-2 text-sm leading-relaxed text-white/70">{{ $settings->mission }}</p>
                            </div>
                        @endif

                        @if ($settings->vision)
                            <div class="border border-navy-700 bg-navy-800 p-6">
                                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gold-500/15 text-gold-300">
                                    <x-ui.icon name="eye" class="h-5 w-5" />
                                </div>

                                <h3 class="mt-4 font-serif text-lg font-semibold text-gold-300">Vision</h3>
                                <p class="mt-2 text-sm leading-relaxed text-white/70">{{ $settings->vision }}</p>
                            </div>
                        @endif
                    </div>

                    <div class="mt-8 flex flex-wrap gap-4">
                        <x-ui.button :href="route('sourcing-process')">How We Work</x-ui.button>
                        <x-ui.button :href="route('quality')" variant="secondary">Quality Standards</x-ui.button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Core Values --}}
    @if ($coreValues->isNotEmpty())
        <section class="bg-white py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <x-ui.section-heading
                    title="Core Values"
                    subtitle="The commitments our clients hold us to, and the ones we hold our mills to." />

                <div class="mt-14 grid gap-10 md:grid-cols-3">
                    @foreach ($coreValues as $value)
                        <div class="text-center">
                            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-gold-500/15 text-gold-600">
                                <x-ui.icon :name="$value->icon" class="h-8 w-8" />
                            </div>

                            <h3 class="mt-5 font-serif text-xl font-semibold text-navy-900">{{ $value->title }}</h3>
                            <p class="mx-auto mt-3 max-w-sm text-sm leading-relaxed text-navy-700">{{ $value->body }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Testimonials --}}
    @if ($testimonials->isNotEmpty())
        <section class="bg-cream-100 py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <x-ui.section-heading title="What Our Clients Say" />

                <div class="mt-14 grid gap-6 lg:grid-cols-3">
                    @foreach ($testimonials as $testimonial)
                        <figure class="flex flex-col border border-navy-900/10 bg-white p-6">
                            <x-ui.icon name="chat-bubble-left-right" class="h-7 w-7 text-gold-500" />

                            <blockquote class="mt-4 flex-1 text-sm leading-relaxed text-navy-700">
                                {{ $testimonial->quote }}
                            </blockquote>

                            <figcaption class="mt-5 border-t border-navy-900/10 pt-4 text-sm">
                                <span class="font-semibold text-navy-900">{{ $testimonial->author_name }}</span>

                                @if ($testimonial->author_title || $testimonial->company)
                                    <span class="mt-0.5 block text-xs text-navy-700/70">
                                        {{ collect([$testimonial->author_title, $testimonial->company])->filter()->implode(', ') }}
                                    </span>
                                @endif
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-ui.cta-band />
</x-layouts.app>
