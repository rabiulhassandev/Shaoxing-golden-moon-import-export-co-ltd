@php
    // Technical capability lists. Stable copy, so held here rather than in the
    // database; move to a table if these start changing per client.
    $labTests = [
        'Colour fastness to light, washing and rubbing',
        'Shrinkage and dimensional stability',
        'Tensile strength and tear resistance',
        'Composition and blend-ratio analysis',
        'Pilling and abrasion resistance',
    ];

    $inspections = [
        'Pre-production inspection (PPI)',
        'During-production inspection (DPI)',
        'Final random inspection (FRI) at AQL 2.5',
        'Loading supervision on request',
    ];
@endphp

<x-layouts.app
    title="Quality & Compliance"
    description="In-house lab testing, on-site factory inspection and documented quality control on every fabric order.">

    <x-ui.page-hero
        title="Quality Control & Compliance Standards"
        intro="Our commitment to excellence through rigorous testing, meticulous inspection and documented reporting on every order."
        :breadcrumbs="[['label' => 'Quality & Compliance']]"
        image="{{ asset('storage/fabrics/swatch-9.jpg') }}" />

    {{-- Testing and inspection --}}
    <section class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-12 lg:grid-cols-2 lg:gap-16">
                @foreach ([
                    ['icon' => 'beaker', 'title' => 'In-House Lab Testing', 'items' => $labTests,
                     'body' => 'Every quality is tested before it is offered, and again against your approved standard before bulk ships.'],
                    ['icon' => 'clipboard-document-check', 'title' => 'On-Site Factory Inspections', 'items' => $inspections,
                     'body' => 'Our inspectors attend the mill in person at each production stage, not only at the end.'],
                ] as $block)
                    <div>
                        <div class="flex h-14 w-14 items-center justify-center rounded-full bg-gold-500/15 text-gold-600">
                            <x-ui.icon :name="$block['icon']" class="h-7 w-7" />
                        </div>

                        <h2 class="mt-5 font-serif text-2xl font-semibold text-navy-900">{{ $block['title'] }}</h2>
                        <p class="mt-3 text-sm leading-relaxed text-navy-700">{{ $block['body'] }}</p>

                        <ul class="mt-6 space-y-3">
                            @foreach ($block['items'] as $item)
                                <li class="flex gap-3 text-sm text-navy-700">
                                    <x-ui.icon name="check-circle" class="mt-0.5 h-5 w-5 shrink-0 text-gold-500" />
                                    {{ $item }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Certifications: only rendered once a credential has been verified and activated. --}}
    @if ($certifications->isNotEmpty())
        <section class="bg-navy-900 py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <x-ui.section-heading
                    tone="light"
                    title="International Certifications"
                    subtitle="Independently audited standards we hold. Documentation is supplied per order." />

                <div class="mt-14 grid gap-6 md:grid-cols-3">
                    @foreach ($certifications as $certification)
                        <div class="border border-navy-700 bg-navy-800 p-6 text-center">
                            @if ($certification->logo_path)
                                <img src="{{ Storage::disk('public')->url($certification->logo_path) }}"
                                     alt="{{ $certification->name }}" class="mx-auto h-16 object-contain">
                            @else
                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-gold-500/15 text-gold-300">
                                    <x-ui.icon name="check-badge" class="h-8 w-8" />
                                </div>
                            @endif

                            <h3 class="mt-5 font-serif text-lg font-semibold text-gold-300">{{ $certification->name }}</h3>

                            @if ($certification->standard_number)
                                <p class="mt-1 text-xs tracking-wide text-white/50 uppercase">
                                    {{ $certification->standard_number }}
                                </p>
                            @endif

                            @if ($certification->description)
                                <p class="mt-3 text-sm leading-relaxed text-white/70">{{ $certification->description }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Reporting --}}
    <section class="bg-cream-100 py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <h2 class="font-serif text-3xl font-semibold tracking-tight text-navy-900">
                    Every Order Ships With Its Paperwork
                </h2>

                <p class="mt-4 text-base leading-relaxed text-navy-700">
                    Test results, inspection reports and, where applicable, certification documentation are
                    issued per lot and travel with the shipment. If a result falls outside the agreed tolerance
                    we tell you before the goods leave the mill, not after they arrive.
                </p>

                <x-ui.button :href="route('contact')" class="mt-8">Discuss Your Standards</x-ui.button>
            </div>
        </div>
    </section>
</x-layouts.app>
