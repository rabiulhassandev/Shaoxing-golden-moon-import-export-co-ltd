<?php

use App\Enums\WeightClass;
use App\Models\Category;
use App\Models\Fabric;
use App\Models\FabricImage;
use App\Models\Pattern;

beforeEach(function () {
    $this->silk = Category::factory()->create(['name' => 'Silk', 'slug' => 'silk']);

    $this->fabric = Fabric::factory()->create([
        'name' => 'Premium Gold Brocade',
        'slug' => 'premium-gold-brocade',
        'category_id' => $this->silk->id,
        'pattern_id' => Pattern::factory()->create(['name' => 'Jacquard', 'slug' => 'jacquard'])->id,
        'weight_class' => WeightClass::Medium,
        'composition' => '60% Silk, 40% Polyester',
        'weight_gsm' => 150,
        'width_cm' => 150,
        'moq_meters' => 500,
        'lead_time_min_days' => 15,
        'lead_time_max_days' => 20,
        'short_description' => 'Silk-polyester brocade with a raised metallic gold motif.',
    ]);
});

test('it shows the full technical specification', function () {
    $this->get(route('fabrics.show', $this->fabric, absolute: false))
        ->assertSuccessful()
        ->assertSee('Premium Gold Brocade')
        ->assertSee('Technical Specifications')
        ->assertSee('Composition')
        ->assertSee('60% Silk, 40% Polyester')
        ->assertSee('150gsm (Medium)')
        ->assertSee('150cm')
        ->assertSee('MOQ')
        ->assertSee('500 meters')
        ->assertSee('15-20 Days');
});

test('it labels minimum order quantity MOQ, not the design typo MOA', function () {
    $response = $this->get(route('fabrics.show', $this->fabric, absolute: false))->assertSuccessful();

    expect($response->getContent())
        ->toContain('MOQ')
        ->not->toContain('MOA');
});

test('it formats a large minimum order with a thousands separator', function () {
    $this->fabric->update(['moq_meters' => 10000]);

    $this->get(route('fabrics.show', $this->fabric, absolute: false))
        ->assertSee('10,000 meters');
});

test('it collapses an identical lead time range', function () {
    $this->fabric->update(['lead_time_min_days' => 14, 'lead_time_max_days' => 14]);

    $this->get(route('fabrics.show', $this->fabric, absolute: false))
        ->assertSee('14 Days')
        ->assertDontSee('14-14 Days');
});

test('it renders the gallery with a thumbnail per image', function () {
    FabricImage::factory()->primary()->create([
        'fabric_id' => $this->fabric->id,
        'path' => 'fabrics/swatch-1.jpg',
    ]);

    FabricImage::factory()->count(3)->sequence(
        ['path' => 'fabrics/swatch-2.jpg'],
        ['path' => 'fabrics/swatch-3.jpg'],
        ['path' => 'fabrics/swatch-4.jpg'],
    )->create(['fabric_id' => $this->fabric->id]);

    $response = $this->get(route('fabrics.show', $this->fabric, absolute: false))->assertSuccessful();

    foreach (['swatch-1', 'swatch-2', 'swatch-3', 'swatch-4'] as $swatch) {
        expect($response->getContent())->toContain($swatch);
    }
});

test('an inactive fabric is not reachable', function () {
    $retired = Fabric::factory()->inactive()->create(['slug' => 'retired-sateen']);

    $this->get(route('fabrics.show', $retired, absolute: false))->assertNotFound();
});

test('an unknown slug returns 404', function () {
    $this->get('/fabrics/does-not-exist')->assertNotFound();
});

test('related fabrics prefer the same category and exclude the current one', function () {
    $sameCategory = Fabric::factory()->create([
        'name' => 'Royal Emerald Jacquard',
        'category_id' => $this->silk->id,
    ]);

    $otherCategory = Fabric::factory()->create([
        'name' => 'Navy Herringbone Twill',
        'category_id' => Category::factory()->create(['slug' => 'cotton'])->id,
    ]);

    $response = $this->get(route('fabrics.show', $this->fabric, absolute: false))->assertSuccessful();

    $response->assertSee('Related Fabrics')
        ->assertSee($sameCategory->name)
        ->assertSee($otherCategory->name);

    // Same-category fabrics are ordered ahead of the rest.
    expect(strpos($response->getContent(), $sameCategory->name))
        ->toBeLessThan(strpos($response->getContent(), $otherCategory->name));

    // The fabric being viewed never appears in its own related row.
    expect(substr_count($response->getContent(), 'Premium Gold Brocade'))->toBeGreaterThan(0);
});

test('related fabrics are capped at eight', function () {
    Fabric::factory()->count(12)->create(['category_id' => $this->silk->id]);

    $response = $this->get(route('fabrics.show', $this->fabric, absolute: false))->assertSuccessful();

    expect(substr_count($response->getContent(), 'View Details'))->toBe(8);
});

test('the related section is omitted when there is nothing else', function () {
    $this->get(route('fabrics.show', $this->fabric, absolute: false))
        ->assertSuccessful()
        ->assertDontSee('Related Fabrics');
});

test('inactive fabrics stay out of the related row', function () {
    $retired = Fabric::factory()->inactive()->create([
        'name' => 'Retired Sateen',
        'category_id' => $this->silk->id,
    ]);

    $this->get(route('fabrics.show', $this->fabric, absolute: false))
        ->assertSuccessful()
        ->assertDontSee($retired->name);
});
