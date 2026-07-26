@php
    $gallery = $fabric->images;
    $specs = [
        'Composition' => $fabric->composition,
        'Weight' => "{$fabric->weight_gsm}gsm ({$fabric->weight_class->label()})",
        'Width' => "{$fabric->width_cm}cm",
        'MOQ' => number_format($fabric->moq_meters) . ' meters',
        'Lead Time' => $fabric->leadTime(),
    ];
@endphp

<x-layouts.app :title="$fabric->name" :description="$fabric->short_description">

    <x-ui.page-hero
        title="Fabric Details and Technical Specs"
        :breadcrumbs="[
            ['label' => 'Fabric Showroom', 'href' => route('fabrics.index')],
            ['label' => $fabric->name],
        ]" />

    <section class="bg-navy-900 pb-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-2">

                {{-- Gallery --}}
                <div x-data="{ active: '{{ $gallery->first()?->url() }}' }">
                    <div class="aspect-square overflow-hidden bg-navy-950/40">
                        @if ($gallery->isNotEmpty())
                            <img :src="active" src="{{ $gallery->first()->url() }}"
                                 alt="{{ $gallery->first()->alt ?? $fabric->name }}"
                                 class="h-full w-full object-cover">
                        @endif
                    </div>

                    @if ($gallery->count() > 1)
                        <div class="mt-4 grid grid-cols-4 gap-3">
                            @foreach ($gallery as $image)
                                <button type="button"
                                        @click="active = '{{ $image->url() }}'"
                                        :class="active === '{{ $image->url() }}' ? 'border-gold-500' : 'border-transparent hover:border-gold-500/50'"
                                        class="aspect-square overflow-hidden border-2 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold-300">
                                    <img src="{{ $image->url() }}" alt="{{ $image->alt ?? $fabric->name }}"
                                         class="h-full w-full object-cover" loading="lazy">
                                    <span class="sr-only">View image {{ $loop->iteration }} of {{ $gallery->count() }}</span>
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Details --}}
                <div>
                    <p class="text-xs tracking-[0.15em] text-gold-500 uppercase">
                        {{ $fabric->category->name }}
                        @if ($fabric->pattern)
                            &middot; {{ $fabric->pattern->name }}
                        @endif
                    </p>

                    <h2 class="mt-3 font-serif text-3xl font-semibold tracking-tight text-gold-300 sm:text-4xl">
                        {{ $fabric->name }}
                    </h2>

                    <p class="mt-5 text-base leading-relaxed text-white/75">{{ $fabric->short_description }}</p>

                    <h3 class="mt-10 font-serif text-xl font-semibold text-white">Technical Specifications</h3>

                    <div class="mt-4 overflow-x-auto">
                        <table class="w-full border-collapse text-sm">
                            <caption class="sr-only">Technical specifications for {{ $fabric->name }}</caption>
                            <tbody>
                                @foreach ($specs as $term => $value)
                                    <tr>
                                        <th scope="row"
                                            class="w-2/5 border border-navy-700 bg-gold-700 px-4 py-3 text-left font-semibold text-white">
                                            {{ $term }}
                                        </th>
                                        <td class="border border-navy-700 bg-white px-4 py-3 text-navy-900">
                                            {{ $value }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-8 flex flex-wrap gap-4">
                        <x-ui.button :href="route('contact', ['fabric' => $fabric->slug])">
                            Request Free Sample
                        </x-ui.button>

                        <livewire:add-to-quote :fabric="$fabric" :wire:key="'add-to-quote-' . $fabric->id" />
                    </div>

                    @if ($fabric->description)
                        <div class="mt-10 border-t border-navy-700 pt-8">
                            <h3 class="font-serif text-xl font-semibold text-white">About This Fabric</h3>
                            <p class="mt-4 text-sm leading-relaxed text-white/70">{{ $fabric->description }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Related --}}
    @if ($relatedFabrics->isNotEmpty())
        <section class="bg-navy-950 py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <h2 class="text-center font-serif text-3xl font-semibold tracking-tight text-gold-300">
                    Related Fabrics
                </h2>

                <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($relatedFabrics as $related)
                        <x-fabric.card
                            tone="dark"
                            :name="$related->name"
                            :specs="$related->specSummary()"
                            :image="$related->primaryImage?->url()"
                            :href="route('fabrics.show', $related)">

                            <x-ui.button :href="route('fabrics.show', $related)" size="sm" class="w-full">
                                View Details
                            </x-ui.button>
                        </x-fabric.card>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-ui.cta-band />
</x-layouts.app>
