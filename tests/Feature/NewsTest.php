<?php

use App\Models\NewsPost;

test('the index lists published posts newest first', function () {
    $older = NewsPost::factory()->create([
        'title' => 'An Older Article',
        'published_at' => now()->subMonths(2),
    ]);

    $newer = NewsPost::factory()->create([
        'title' => 'A Newer Article',
        'published_at' => now()->subDay(),
    ]);

    $response = $this->get(route('news.index', absolute: false))->assertSuccessful();

    $response->assertSee($newer->title)->assertSee($older->title);

    expect(strpos($response->getContent(), $newer->title))
        ->toBeLessThan(strpos($response->getContent(), $older->title));
});

test('drafts are not listed', function () {
    $draft = NewsPost::factory()->draft()->create(['title' => 'Unfinished Thoughts']);

    $this->get(route('news.index', absolute: false))
        ->assertSuccessful()
        ->assertDontSee($draft->title);
});

test('a post scheduled for the future is not listed', function () {
    $scheduled = NewsPost::factory()->create([
        'title' => 'Embargoed Until Next Week',
        'published_at' => now()->addWeek(),
    ]);

    $this->get(route('news.index', absolute: false))
        ->assertSuccessful()
        ->assertDontSee($scheduled->title);
});

test('the index shows an empty state when nothing is published', function () {
    $this->get(route('news.index', absolute: false))
        ->assertSuccessful()
        ->assertSee('Nothing published yet');
});

test('the index paginates at nine per page', function () {
    NewsPost::factory()->count(11)->create();

    $response = $this->get(route('news.index', absolute: false))->assertSuccessful();

    expect(substr_count($response->getContent(), 'Read article'))->toBe(9);
});

test('a published post renders its body and date', function () {
    $post = NewsPost::factory()->create([
        'title' => 'Reading a Fabric Specification',
        'slug' => 'reading-a-fabric-specification',
        'excerpt' => 'Weight and width decide your cost per garment.',
        'body' => '<p>Fabric is quoted by the metre but consumed by the garment.</p>',
        'published_at' => now()->subWeek(),
    ]);

    $this->get(route('news.show', $post, absolute: false))
        ->assertSuccessful()
        ->assertSee('Reading a Fabric Specification')
        ->assertSee('Weight and width decide your cost per garment.')
        ->assertSee('Fabric is quoted by the metre but consumed by the garment.')
        ->assertSee($post->published_at->format('j F Y'));
});

test('post body html is rendered rather than escaped', function () {
    $post = NewsPost::factory()->create([
        'body' => '<p>First paragraph.</p>'."\n".'<p>Second paragraph.</p>',
    ]);

    $content = $this->get(route('news.show', $post, absolute: false))->assertSuccessful()->getContent();

    expect($content)
        ->toContain('<p>First paragraph.</p>')
        ->not->toContain('&lt;p&gt;First paragraph.');
});

test('a draft is not reachable directly', function () {
    $draft = NewsPost::factory()->draft()->create(['slug' => 'unfinished-thoughts']);

    $this->get(route('news.show', $draft, absolute: false))->assertNotFound();
});

test('a future dated post is not reachable directly', function () {
    $scheduled = NewsPost::factory()->create([
        'slug' => 'embargoed',
        'published_at' => now()->addWeek(),
    ]);

    $this->get(route('news.show', $scheduled, absolute: false))->assertNotFound();
});

test('an unknown slug returns 404', function () {
    $this->get('/news/does-not-exist')->assertNotFound();
});

test('a post suggests up to three others, excluding itself', function () {
    $post = NewsPost::factory()->create(['title' => 'The Current Article']);
    NewsPost::factory()->count(5)->create();

    $response = $this->get(route('news.show', $post, absolute: false))->assertSuccessful();

    $response->assertSee('More From Our Team');

    // The current article's title appears in the hero and breadcrumb, but must
    // not be repeated as one of the suggestions.
    expect(substr_count($response->getContent(), 'The Current Article'))->toBeLessThanOrEqual(3);
});

test('the more posts section is omitted when there is only one article', function () {
    $post = NewsPost::factory()->create();

    $this->get(route('news.show', $post, absolute: false))
        ->assertSuccessful()
        ->assertDontSee('More From Our Team');
});
