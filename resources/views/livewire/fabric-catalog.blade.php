<div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    <div class="grid gap-10 lg:grid-cols-[17rem_1fr]">

        {{-- Filter sidebar --}}
        <aside class="lg:sticky lg:top-28 lg:self-start">
            <div class="border border-navy-700 bg-navy-900">
                <div class="flex items-center justify-between bg-gold-500 px-5 py-3">
                    <h2 class="text-sm font-semibold tracking-[0.15em] text-navy-950 uppercase">Filter By</h2>

                    @if ($this->hasActiveFilters())
                        <button type="button" wire:click="clearFilters"
                                class="text-xs font-medium text-navy-950 underline underline-offset-2 hover:no-underline">
                            Clear
                        </button>
                    @endif
                </div>

                <div class="p-5">
                    <label for="catalog-search" class="sr-only">Search fabrics</label>
                    <div class="relative">
                        <input type="search" id="catalog-search" wire:model.live.debounce.400ms="search"
                               placeholder="Search by name or composition"
                               class="w-full border border-navy-700 bg-navy-950 py-2.5 pr-3 pl-9 text-sm text-white placeholder:text-white/40 focus:border-gold-500 focus:outline-none">
                        <x-ui.icon name="magnifying-glass"
                                   class="pointer-events-none absolute top-1/2 left-2.5 h-4 w-4 -translate-y-1/2 text-white/40" />
                    </div>
                </div>

                <x-fabric.filter-group label="Category">
                    @foreach ($categoryOptions as $category)
                        <x-fabric.filter-option
                            wire:key="category-{{ $category->id }}"
                            wire:model.live="categories"
                            :value="$category->slug"
                            :label="$category->name"
                            :checked="in_array($category->slug, $categories, true)" />
                    @endforeach
                </x-fabric.filter-group>

                <x-fabric.filter-group label="Pattern">
                    @foreach ($patternOptions as $pattern)
                        <x-fabric.filter-option
                            wire:key="pattern-{{ $pattern->id }}"
                            wire:model.live="patterns"
                            :value="$pattern->slug"
                            :label="$pattern->name"
                            :checked="in_array($pattern->slug, $patterns, true)" />
                    @endforeach
                </x-fabric.filter-group>

                <x-fabric.filter-group label="Weight" :last="true">
                    @foreach ($weightOptions as $weight)
                        <x-fabric.filter-option
                            wire:key="weight-{{ $weight->value }}"
                            wire:model.live="weights"
                            :value="$weight->value"
                            :label="$weight->label()"
                            :hint="$weight->gsmRange()"
                            :checked="in_array($weight->value, $weights, true)" />
                    @endforeach
                </x-fabric.filter-group>
            </div>
        </aside>

        {{-- Results --}}
        <div>
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-navy-900/10 pb-5">
                <p class="text-sm text-navy-700" aria-live="polite">
                    @if ($fabrics->total() === 0)
                        No fabrics match your filters
                    @else
                        Showing <span class="font-semibold text-navy-900">{{ $fabrics->firstItem() }}–{{ $fabrics->lastItem() }}</span>
                        of <span class="font-semibold text-navy-900">{{ $fabrics->total() }}</span> fabrics
                    @endif
                </p>

                <div class="flex items-center gap-2">
                    <label for="catalog-sort" class="text-sm text-navy-700">Sort</label>
                    <select id="catalog-sort" wire:model.live="sort"
                            class="border border-navy-900/20 bg-white px-3 py-2 text-sm text-navy-900 focus:border-gold-500 focus:outline-none">
                        <option value="featured">Featured first</option>
                        <option value="name">Name A–Z</option>
                        <option value="lightest">Lightest first</option>
                        <option value="heaviest">Heaviest first</option>
                    </select>
                </div>
            </div>

            <div wire:loading.class="opacity-50" class="transition-opacity">
                @if ($fabrics->isEmpty())
                    <div class="mt-16 text-center">
                        <x-ui.icon name="magnifying-glass" class="mx-auto h-10 w-10 text-navy-900/25" />
                        <p class="mt-4 font-serif text-xl font-semibold text-navy-900">Nothing matches that combination</p>
                        <p class="mx-auto mt-2 max-w-md text-sm text-navy-700">
                            Try removing a filter, or tell us what you need and we will source it directly.
                        </p>

                        <div class="mt-6 flex flex-wrap justify-center gap-3">
                            @if ($this->hasActiveFilters())
                                <x-ui.button wire:click="clearFilters" variant="outline">Clear Filters</x-ui.button>
                            @endif
                            <x-ui.button :href="route('contact')">Request a Custom Fabric</x-ui.button>
                        </div>
                    </div>
                @else
                    <div class="mt-8 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($fabrics as $fabric)
                            <x-fabric.card
                                wire:key="fabric-{{ $fabric->id }}"
                                :name="$fabric->name"
                                :specs="$fabric->specSummary()"
                                :image="$fabric->primaryImage?->url()"
                                :href="route('fabrics.show', $fabric)">

                                <x-slot:overlay>
                                    <button type="button" wire:click="openQuickView('{{ $fabric->slug }}')"
                                            class="bg-gold-500 px-4 py-2 text-xs font-semibold tracking-wide text-navy-950 uppercase transition-colors hover:bg-gold-300">
                                        Quick View
                                    </button>
                                </x-slot:overlay>

                                <p class="text-xs text-navy-700/70">{{ $fabric->category->name }}</p>

                                <x-ui.button
                                    :href="route('contact', ['fabric' => $fabric->slug])"
                                    size="sm"
                                    class="w-full">
                                    Request Sample
                                </x-ui.button>
                            </x-fabric.card>
                        @endforeach
                    </div>

                    @if ($fabrics->hasPages())
                        <div class="mt-12">
                            {{ $fabrics->onEachSide(1)->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>

    {{-- Quick view --}}
    @if ($this->quickViewFabric)
        @php($fabric = $this->quickViewFabric)

        <div class="fixed inset-0 z-100 flex items-end justify-center bg-navy-950/70 p-4 sm:items-center"
             wire:click.self="closeQuickView"
             x-data
             x-on:keydown.escape.window="$wire.closeQuickView()"
             role="dialog" aria-modal="true" aria-labelledby="quick-view-title">

            <div class="max-h-[90vh] w-full max-w-3xl overflow-y-auto bg-white shadow-2xl">
                <div class="grid sm:grid-cols-2">
                    <div class="aspect-square bg-navy-950/10">
                        @if ($fabric->primaryImage)
                            <img src="{{ $fabric->primaryImage->url() }}" alt="{{ $fabric->primaryImage->alt }}"
                                 class="h-full w-full object-cover">
                        @endif
                    </div>

                    <div class="flex flex-col p-6">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-xs tracking-wide text-gold-700 uppercase">{{ $fabric->category->name }}</p>
                                <h2 id="quick-view-title" class="mt-1 font-serif text-2xl font-semibold text-navy-900">
                                    {{ $fabric->name }}
                                </h2>
                            </div>

                            <button type="button" wire:click="closeQuickView"
                                    class="-mt-1 shrink-0 p-1 text-navy-700 transition-colors hover:text-navy-900"
                                    aria-label="Close quick view">
                                <x-ui.icon name="x-mark" class="h-5 w-5" />
                            </button>
                        </div>

                        <p class="mt-4 text-sm leading-relaxed text-navy-700">{{ $fabric->short_description }}</p>

                        <dl class="mt-5 space-y-2 text-sm">
                            @foreach ([
                                'Composition' => $fabric->composition,
                                'Weight' => "{$fabric->weight_gsm}gsm ({$fabric->weight_class->label()})",
                                'Width' => "{$fabric->width_cm}cm",
                                'MOQ' => number_format($fabric->moq_meters) . ' meters',
                                'Lead Time' => $fabric->leadTime(),
                            ] as $term => $value)
                                <div class="flex justify-between gap-4 border-b border-navy-900/10 pb-2">
                                    <dt class="text-navy-700">{{ $term }}</dt>
                                    <dd class="text-right font-medium text-navy-900">{{ $value }}</dd>
                                </div>
                            @endforeach
                        </dl>

                        <div class="mt-6 flex flex-wrap gap-3">
                            <x-ui.button :href="route('fabrics.show', $fabric)" size="sm">Full Details</x-ui.button>
                            <x-ui.button :href="route('contact', ['fabric' => $fabric->slug])" variant="outline" size="sm">
                                Request Sample
                            </x-ui.button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
