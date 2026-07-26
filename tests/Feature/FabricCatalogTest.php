<?php

use App\Enums\WeightClass;
use App\Livewire\FabricCatalog;
use App\Models\Category;
use App\Models\Fabric;
use App\Models\Pattern;
use Livewire\Livewire;

beforeEach(function () {
    $this->silk = Category::factory()->create(['name' => 'Silk', 'slug' => 'silk']);
    $this->cotton = Category::factory()->create(['name' => 'Cotton', 'slug' => 'cotton']);

    $this->floral = Pattern::factory()->create(['name' => 'Floral', 'slug' => 'floral']);
    $this->solid = Pattern::factory()->create(['name' => 'Solid', 'slug' => 'solid']);

    $this->silkFloral = Fabric::factory()->create([
        'name' => 'Ivory Floral Silk',
        'slug' => 'ivory-floral-silk',
        'category_id' => $this->silk->id,
        'pattern_id' => $this->floral->id,
        'weight_class' => WeightClass::Light,
        'weight_gsm' => 80,
        'composition' => '100% Silk',
    ]);

    $this->cottonSolid = Fabric::factory()->create([
        'name' => 'Navy Solid Cotton',
        'slug' => 'navy-solid-cotton',
        'category_id' => $this->cotton->id,
        'pattern_id' => $this->solid->id,
        'weight_class' => WeightClass::Heavy,
        'weight_gsm' => 300,
        'composition' => '100% Cotton',
    ]);
});

test('it lists every active fabric by default', function () {
    Livewire::test(FabricCatalog::class)
        ->assertSee('Ivory Floral Silk')
        ->assertSee('Navy Solid Cotton');
});

test('it hides inactive fabrics', function () {
    $retired = Fabric::factory()->inactive()->create(['name' => 'Retired Sateen']);

    Livewire::test(FabricCatalog::class)->assertDontSee($retired->name);
});

test('it filters by category', function () {
    Livewire::test(FabricCatalog::class)
        ->set('categories', ['silk'])
        ->assertSee('Ivory Floral Silk')
        ->assertDontSee('Navy Solid Cotton');
});

test('it filters by pattern', function () {
    Livewire::test(FabricCatalog::class)
        ->set('patterns', ['solid'])
        ->assertSee('Navy Solid Cotton')
        ->assertDontSee('Ivory Floral Silk');
});

test('it filters by weight class', function () {
    Livewire::test(FabricCatalog::class)
        ->set('weights', [WeightClass::Heavy->value])
        ->assertSee('Navy Solid Cotton')
        ->assertDontSee('Ivory Floral Silk');
});

test('it combines filters as an intersection', function () {
    Livewire::test(FabricCatalog::class)
        ->set('categories', ['silk'])
        ->set('patterns', ['solid'])
        ->assertDontSee('Ivory Floral Silk')
        ->assertDontSee('Navy Solid Cotton')
        ->assertSee('Nothing matches that combination');
});

test('multi-select within one group is a union', function () {
    Livewire::test(FabricCatalog::class)
        ->set('categories', ['silk', 'cotton'])
        ->assertSee('Ivory Floral Silk')
        ->assertSee('Navy Solid Cotton');
});

test('it searches name and composition', function () {
    Livewire::test(FabricCatalog::class)
        ->set('search', 'Floral')
        ->assertSee('Ivory Floral Silk')
        ->assertDontSee('Navy Solid Cotton');

    Livewire::test(FabricCatalog::class)
        ->set('search', '100% Cotton')
        ->assertSee('Navy Solid Cotton')
        ->assertDontSee('Ivory Floral Silk');
});

test('search wildcards are matched literally, not as patterns', function () {
    // Nothing in this fabric's searchable columns contains a literal "%".
    Fabric::factory()->create([
        'name' => 'Plain Wool',
        'slug' => 'plain-wool',
        'composition' => 'Pure Wool',
        'short_description' => 'An undyed wool with a dry handle.',
    ]);

    // "%" as a wildcard would match everything; as a literal it matches only
    // the fabrics whose composition actually contains a percent sign.
    Livewire::test(FabricCatalog::class)
        ->set('search', '%')
        ->assertSee('Ivory Floral Silk')
        ->assertSee('Navy Solid Cotton')
        ->assertDontSee('Plain Wool');
});

test('clearing filters restores the full list', function () {
    Livewire::test(FabricCatalog::class)
        ->set('categories', ['silk'])
        ->set('search', 'Floral')
        ->assertDontSee('Navy Solid Cotton')
        ->call('clearFilters')
        ->assertSet('categories', [])
        ->assertSet('search', '')
        ->assertSee('Navy Solid Cotton');
});

test('changing a filter returns to the first page', function () {
    Fabric::factory()->count(20)->create(['category_id' => $this->silk->id]);

    Livewire::test(FabricCatalog::class)
        ->call('gotoPage', 2)
        ->assertSet('paginators.page', 2)
        ->set('categories', ['cotton'])
        ->assertSet('paginators.page', 1);
});

test('it paginates at twelve per page', function () {
    Fabric::factory()->count(20)->create();

    $component = Livewire::test(FabricCatalog::class);

    expect(substr_count($component->html(), 'Request Sample'))->toBe(12);
});

test('quick view opens and closes', function () {
    Livewire::test(FabricCatalog::class)
        ->assertDontSee('Lead Time')
        ->call('openQuickView', 'ivory-floral-silk')
        ->assertSee('Lead Time')
        ->assertSee('100% Silk')
        ->call('closeQuickView')
        ->assertDontSee('Lead Time');
});

test('quick view ignores an inactive fabric', function () {
    $retired = Fabric::factory()->inactive()->create(['slug' => 'retired-sateen']);

    Livewire::test(FabricCatalog::class)
        ->call('openQuickView', $retired->slug)
        ->assertDontSee('Lead Time');
});

test('sorting by weight orders lightest first', function () {
    $component = Livewire::test(FabricCatalog::class)->set('sort', 'lightest')->html();

    expect(strpos($component, 'Ivory Floral Silk'))->toBeLessThan(strpos($component, 'Navy Solid Cotton'));
});

test('sorting by weight orders heaviest first', function () {
    $component = Livewire::test(FabricCatalog::class)->set('sort', 'heaviest')->html();

    expect(strpos($component, 'Navy Solid Cotton'))->toBeLessThan(strpos($component, 'Ivory Floral Silk'));
});

test('filters survive in the url as shareable query string', function () {
    Livewire::withQueryParams(['category' => ['silk'], 'q' => 'Floral'])
        ->test(FabricCatalog::class)
        ->assertSet('categories', ['silk'])
        ->assertSet('search', 'Floral')
        ->assertSee('Ivory Floral Silk')
        ->assertDontSee('Navy Solid Cotton');
});

test('a shared filter url renders its checkboxes already ticked', function () {
    $html = Livewire::withQueryParams(['category' => ['silk']])
        ->test(FabricCatalog::class)
        ->html();

    expect($html)
        ->toContain('value="silk" checked')
        ->not->toContain('value="cotton" checked');
});

test('the catalog page renders the component', function () {
    $this->get(route('fabrics.index', absolute: false))
        ->assertSuccessful()
        ->assertSeeLivewire(FabricCatalog::class)
        ->assertSee('Our Fabric Collection');
});
