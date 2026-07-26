<x-layouts.app :title="$post->title" :description="$post->excerpt">

    <x-ui.page-hero
        :title="$post->title"
        :breadcrumbs="[
            ['label' => 'News', 'href' => route('news.index')],
            ['label' => $post->title],
        ]">

        <p class="mt-6 text-sm tracking-wide text-gold-300 uppercase">
            <time datetime="{{ $post->published_at->toDateString() }}">
                {{ $post->published_at->format('j F Y') }}
            </time>
        </p>
    </x-ui.page-hero>

    <article class="bg-white py-20">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            @if ($post->cover_image)
                <img src="{{ Storage::disk('public')->url($post->cover_image) }}" alt=""
                     class="mb-10 aspect-video w-full object-cover">
            @endif

            <p class="font-serif text-xl leading-relaxed text-navy-900">{{ $post->excerpt }}</p>

            <div class="mt-8 space-y-5 text-base leading-relaxed text-navy-700 [&_a]:text-gold-700 [&_a]:underline [&_h2]:mt-10 [&_h2]:font-serif [&_h2]:text-2xl [&_h2]:font-semibold [&_h2]:text-navy-900 [&_ul]:list-disc [&_ul]:space-y-2 [&_ul]:pl-6">
                {!! $post->body !!}
            </div>

            <div class="mt-12 border-t border-navy-900/10 pt-8">
                <x-ui.button :href="route('news.index')" variant="outline">
                    <x-ui.icon name="arrow-left" class="h-4 w-4" />
                    All Articles
                </x-ui.button>
            </div>
        </div>
    </article>

    @if ($morePosts->isNotEmpty())
        <section class="bg-cream-100 py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <h2 class="text-center font-serif text-3xl font-semibold tracking-tight text-navy-900">
                    More From Our Team
                </h2>

                <div class="mt-12 grid gap-8 md:grid-cols-3">
                    @foreach ($morePosts as $morePost)
                        <article class="border border-navy-900/10 bg-white p-6">
                            <time datetime="{{ $morePost->published_at->toDateString() }}"
                                  class="text-xs tracking-wide text-gold-700 uppercase">
                                {{ $morePost->published_at->format('j F Y') }}
                            </time>

                            <h3 class="mt-2 font-serif text-lg font-semibold text-navy-900">
                                <a href="{{ route('news.show', $morePost) }}"
                                   class="transition-colors hover:text-gold-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold-500">
                                    {{ $morePost->title }}
                                </a>
                            </h3>

                            <p class="mt-3 text-sm leading-relaxed text-navy-700">{{ $morePost->excerpt }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-ui.cta-band />
</x-layouts.app>
