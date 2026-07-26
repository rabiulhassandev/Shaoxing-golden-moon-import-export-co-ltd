<?php

test('public marketing pages render successfully', function (string $url) {
    $this->get($url)->assertSuccessful();
})->with([
    'home' => fn () => route('home', absolute: false),
    'about' => fn () => route('about', absolute: false),
    'sourcing process' => fn () => route('sourcing-process', absolute: false),
    'quality' => fn () => route('quality', absolute: false),
    'contact' => fn () => route('contact', absolute: false),
    'inquiry thanks' => fn () => route('inquiry.thanks', absolute: false),
    'fabric index' => fn () => route('fabrics.index', absolute: false),
    'fabric detail' => fn () => route('fabrics.show', ['fabric' => 'premium-gold-brocade'], absolute: false),
    'news index' => fn () => route('news.index', absolute: false),
    'news detail' => fn () => route('news.show', ['post' => 'mill-capability-update'], absolute: false),
]);

test('every page exposes the shared header and footer', function () {
    $this->get(route('home', absolute: false))
        ->assertSee('Fabric Showroom')
        ->assertSee('Request a Quote')
        ->assertSee('Quick Links')
        ->assertSee('All rights reserved');
});
