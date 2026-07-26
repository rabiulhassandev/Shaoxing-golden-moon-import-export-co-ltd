<x-layouts.app title="News">
    <x-ui.page-hero
        title="Article"
        :breadcrumbs="[
            ['label' => 'News', 'href' => route('news.index')],
            ['label' => 'Article'],
        ]" />

    <x-scaffold-note stage="4">
        Still to build: the article body, publication date and cover image.
    </x-scaffold-note>
</x-layouts.app>
