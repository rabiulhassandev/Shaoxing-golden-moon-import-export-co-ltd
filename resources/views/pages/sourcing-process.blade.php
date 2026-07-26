<x-layouts.app
    title="Sourcing Process"
    description="Our five-step sourcing process: brief, factory audit, sample development, quality control and global logistics.">

    <x-ui.page-hero
        title="Our Sourcing Process"
        intro="A streamlined process that ensures you receive only the finest fabrics — methodically selected, sampled and inspected against your specification."
        :breadcrumbs="[['label' => 'Sourcing Process']]"
        image="{{ asset('storage/fabrics/swatch-4.jpg') }}" />

    @if ($steps->isNotEmpty())
        <section class="bg-white py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <ol class="relative space-y-12 lg:space-y-0">
                    {{-- Connecting line, desktop only. --}}
                    <div class="absolute top-8 right-0 left-0 hidden border-t-2 border-dashed border-gold-500/40 lg:block"
                         aria-hidden="true"></div>

                    <div class="grid gap-12 lg:grid-cols-5 lg:gap-6">
                        @foreach ($steps as $step)
                            <li class="relative flex gap-5 lg:flex-col lg:gap-0 lg:text-center">
                                <div class="flex shrink-0 lg:justify-center">
                                    <div class="relative flex h-16 w-16 items-center justify-center rounded-full border-2 border-gold-500 bg-white text-gold-600">
                                        <x-ui.icon :name="$step->icon" class="h-7 w-7" />

                                        <span class="absolute -top-1.5 -right-1.5 flex h-6 w-6 items-center justify-center rounded-full bg-gold-500 text-xs font-bold text-navy-950">
                                            {{ $loop->iteration }}
                                        </span>
                                    </div>
                                </div>

                                <div class="lg:mt-6">
                                    <h2 class="font-serif text-lg font-semibold text-navy-900">{{ $step->title }}</h2>
                                    <p class="mt-2 text-sm leading-relaxed text-navy-700">{{ $step->body }}</p>
                                </div>
                            </li>
                        @endforeach
                    </div>
                </ol>
            </div>
        </section>
    @endif

    {{-- What you can expect --}}
    <section class="bg-cream-100 py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-ui.section-heading
                title="What You Can Expect"
                subtitle="The commitments that hold across every order, whatever the volume." />

            <div class="mt-14 grid gap-8 md:grid-cols-3">
                @foreach ([
                    ['icon' => 'document-check', 'title' => 'Documented Inspection', 'body' => 'Test reports and inspection results travel with the goods, not on request.'],
                    ['icon' => 'calendar-days', 'title' => 'Realistic Dates', 'body' => 'We quote against a mill\'s actual order book, and flag a slip before it costs you a launch.'],
                    ['icon' => 'user-group', 'title' => 'One Point of Contact', 'body' => 'A single specialist owns your account from first brief through to final delivery.'],
                ] as $item)
                    <div class="border border-navy-900/10 bg-white p-6">
                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-gold-500/15 text-gold-600">
                            <x-ui.icon :name="$item['icon']" class="h-6 w-6" />
                        </div>

                        <h3 class="mt-4 font-serif text-lg font-semibold text-navy-900">{{ $item['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-navy-700">{{ $item['body'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <x-ui.cta-band />
</x-layouts.app>
