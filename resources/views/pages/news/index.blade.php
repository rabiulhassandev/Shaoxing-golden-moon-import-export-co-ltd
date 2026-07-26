<x-layouts.app
    title="News & Insight"
    description="Fabric trends, mill capability updates and practical sourcing guidance from our team in Shaoxing.">

    <x-ui.page-hero
        title="News & Insight"
        intro="Fabric trends, mill capability updates and practical sourcing guidance from our team in Shaoxing."
        :breadcrumbs="[['label' => 'News']]" />

    <section class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if ($posts->isEmpty())
                <div class="mx-auto max-w-md text-center">
                    <x-ui.icon name="newspaper" class="mx-auto h-10 w-10 text-navy-900/25" />
                    <p class="mt-4 font-serif text-xl font-semibold text-navy-900">Nothing published yet</p>
                    <p class="mt-2 text-sm text-navy-700">
                        We are preparing our first articles. In the meantime, tell us what you are sourcing.
                    </p>

                    <x-ui.button :href="route('contact')" class="mt-6">Get in Touch</x-ui.button>
                </div>
            @else
                <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($posts as $post)
                        <article class="group flex flex-col border border-navy-900/10 transition-colors hover:border-gold-500">
                            <a href="{{ route('news.show', $post) }}" class="block aspect-video overflow-hidden bg-navy-950/10"
                               tabindex="-1" aria-hidden="true">
                                @if ($post->cover_image)
                                    <img src="{{ Storage::disk('public')->url($post->cover_image) }}" alt=""
                                         class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                         loading="lazy">
                                @endif
                            </a>

                            <div class="flex flex-1 flex-col p-6">
                                <time datetime="{{ $post->published_at->toDateString() }}"
                                      class="text-xs tracking-wide text-gold-700 uppercase">
                                    {{ $post->published_at->format('j F Y') }}
                                </time>

                                <h2 class="mt-2 font-serif text-lg font-semibold text-navy-900">
                                    <a href="{{ route('news.show', $post) }}"
                                       class="transition-colors hover:text-gold-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold-500">
                                        {{ $post->title }}
                                    </a>
                                </h2>

                                <p class="mt-3 flex-1 text-sm leading-relaxed text-navy-700">{{ $post->excerpt }}</p>

                                <p class="mt-5 text-sm font-semibold text-gold-700">
                                    Read article <span aria-hidden="true">&rarr;</span>
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($posts->hasPages())
                    <div class="mt-12">
                        {{ $posts->onEachSide(1)->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>

    <x-ui.cta-band />
</x-layouts.app>
