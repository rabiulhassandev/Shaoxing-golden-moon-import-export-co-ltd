<?php

use App\Models\Fabric;
use App\Models\SiteSetting;

test('the hero and stats come from site settings', function () {
    SiteSetting::query()->create([
        'company_name' => 'Golden Moon',
        'legal_name' => 'Golden Moon Import & Export Co., Ltd.',
        'hero_eyebrow' => 'Fabric sourcing from China',
        'hero_heading' => 'A Renowned Sourcing Partner',
        'hero_subheading' => 'Matched on specification, verified on quality.',
        'about_heading' => 'Built on Trust',
        'about_intro' => 'We sit between the mills and the studios.',
        'years_experience' => 15,
        'countries_served' => 50,
        'annual_volume' => '1 Million+ metres',
    ]);

    $this->get(route('home', absolute: false))
        ->assertSuccessful()
        ->assertSee('A Renowned Sourcing Partner')
        ->assertSee('Fabric sourcing from China')
        ->assertSee('Built on Trust')
        ->assertSee('15+')
        ->assertSee('50+')
        ->assertSee('1 Million+ metres')
        ->assertSee('Golden Moon Import &amp; Export Co., Ltd.', escape: false);
});

test('the showroom lists featured fabrics with their spec summary', function () {
    $featured = Fabric::factory()->featured()->create([
        'name' => 'Premium Gold Brocade',
        'slug' => 'premium-gold-brocade',
        'composition' => '60% Silk, 40% Polyester',
        'weight_gsm' => 150,
    ]);

    $unfeatured = Fabric::factory()->create(['name' => 'Hidden Quality Twill']);

    // "Fabric Showroom" also appears in the nav and footer, so the section is
    // identified by its own call to action instead.
    $this->get(route('home', absolute: false))
        ->assertSuccessful()
        ->assertSee('View Full Catalogue')
        ->assertSee($featured->name)
        ->assertSee('60% Silk, 40% Polyester, 150gsm')
        ->assertSee(route('fabrics.show', $featured, absolute: false))
        ->assertDontSee($unfeatured->name);
});

test('inactive fabrics stay out of the showroom', function () {
    $inactive = Fabric::factory()->featured()->inactive()->create(['name' => 'Retired Sateen']);

    $this->get(route('home', absolute: false))
        ->assertSuccessful()
        ->assertDontSee($inactive->name);
});

test('the showroom is omitted when nothing is featured', function () {
    Fabric::factory()->create();

    $this->get(route('home', absolute: false))
        ->assertSuccessful()
        ->assertDontSee('View Full Catalogue');
});

test('the homepage renders with no settings row at all', function () {
    expect(SiteSetting::query()->count())->toBe(0);

    $this->get(route('home', absolute: false))
        ->assertSuccessful()
        ->assertSee('Your Renowned Partner in Premium Global Fabric Sourcing');
});

test('the showroom shows at most four fabrics', function () {
    Fabric::factory()->featured()->count(6)->create();

    $response = $this->get(route('home', absolute: false))->assertSuccessful();

    expect(substr_count($response->getContent(), 'View Details'))->toBe(4);
});
