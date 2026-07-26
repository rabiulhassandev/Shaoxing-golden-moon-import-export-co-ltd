<?php

use App\Livewire\AddToQuote;
use App\Livewire\QuoteBasketBadge;
use App\Models\Fabric;
use App\Support\QuoteBasket;
use Livewire\Livewire;

test('the basket starts empty', function () {
    expect(app(QuoteBasket::class)->isEmpty())->toBeTrue()
        ->and(app(QuoteBasket::class)->count())->toBe(0);
});

test('adding is idempotent', function () {
    $basket = app(QuoteBasket::class);

    $basket->add(1);
    $basket->add(1);

    expect($basket->count())->toBe(1);
});

test('toggle adds then removes', function () {
    $basket = app(QuoteBasket::class);

    expect($basket->toggle(7))->toBeTrue()
        ->and($basket->has(7))->toBeTrue()
        ->and($basket->toggle(7))->toBeFalse()
        ->and($basket->has(7))->toBeFalse();
});

test('it refuses to grow beyond twenty fabrics', function () {
    $basket = app(QuoteBasket::class);

    foreach (range(1, 25) as $id) {
        $basket->add($id);
    }

    expect($basket->count())->toBe(20)
        ->and($basket->isFull())->toBeTrue()
        ->and($basket->has(21))->toBeFalse();
});

test('it returns fabrics in the order they were added', function () {
    $first = Fabric::factory()->create();
    $second = Fabric::factory()->create();

    $basket = app(QuoteBasket::class);
    $basket->add($second->id);
    $basket->add($first->id);

    expect($basket->fabrics()->pluck('id')->all())->toBe([$second->id, $first->id]);
});

test('it drops fabrics that have since been deactivated', function () {
    $active = Fabric::factory()->create();
    $retired = Fabric::factory()->inactive()->create();

    $basket = app(QuoteBasket::class);
    $basket->add($active->id);
    $basket->add($retired->id);

    expect($basket->fabrics()->pluck('id')->all())->toBe([$active->id]);
});

test('clearing empties the basket', function () {
    $basket = app(QuoteBasket::class);
    $basket->add(3);
    $basket->clear();

    expect($basket->isEmpty())->toBeTrue();
});

test('the add button toggles state and label', function () {
    $fabric = Fabric::factory()->create();

    Livewire::test(AddToQuote::class, ['fabric' => $fabric])
        ->assertSet('inBasket', false)
        ->assertSee('Add to Quote')
        ->call('toggle')
        ->assertSet('inBasket', true)
        ->assertSee('Added to Quote')
        ->assertDispatched('quote-basket-updated')
        ->call('toggle')
        ->assertSet('inBasket', false)
        ->assertSee('Add to Quote');
});

test('the button reflects a fabric already in the basket on mount', function () {
    $fabric = Fabric::factory()->create();
    app(QuoteBasket::class)->add($fabric->id);

    Livewire::test(AddToQuote::class, ['fabric' => $fabric])
        ->assertSet('inBasket', true)
        ->assertSee('Added to Quote');
});

test('the header badge hides at zero and shows the count otherwise', function () {
    Livewire::test(QuoteBasketBadge::class)
        ->assertSet('count', 0)
        ->assertDontSee('shortlisted for a quote');

    app(QuoteBasket::class)->add(1);
    app(QuoteBasket::class)->add(2);

    Livewire::test(QuoteBasketBadge::class)
        ->assertSet('count', 2)
        ->assertSee('shortlisted for a quote');
});

test('the badge updates when the add button dispatches', function () {
    $fabric = Fabric::factory()->create();

    Livewire::test(QuoteBasketBadge::class)
        ->assertSet('count', 0)
        ->dispatch('quote-basket-updated')
        ->assertSet('count', 0);

    app(QuoteBasket::class)->add($fabric->id);

    Livewire::test(QuoteBasketBadge::class)
        ->dispatch('quote-basket-updated')
        ->assertSet('count', 1);
});

test('the add to quote button appears on the fabric detail page', function () {
    $fabric = Fabric::factory()->create();

    $this->get(route('fabrics.show', $fabric, absolute: false))
        ->assertSuccessful()
        ->assertSeeLivewire(AddToQuote::class)
        ->assertSee('Add to Quote');
});
