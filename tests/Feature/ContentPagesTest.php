<?php

use App\Models\Certification;
use App\Models\CoreValue;
use App\Models\ProcessStep;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Database\Seeders\ContentSeeder;

test('the about page shows story, mission, vision and stats from settings', function () {
    SiteSetting::query()->create([
        'company_name' => 'Golden Moon',
        'legal_name' => 'Golden Moon Import & Export Co., Ltd.',
        'hero_heading' => 'A Renowned Sourcing Partner',
        'about_heading' => 'Our Story',
        'about_intro' => 'We sit between the mills of Zhejiang and the design studios of Europe.',
        'mission' => 'Dependable access to Chinese textile capacity.',
        'vision' => 'The partner global brands name first.',
        'years_experience' => 15,
        'countries_served' => 50,
        'clients_served' => 500,
    ]);

    $this->get(route('about', absolute: false))
        ->assertSuccessful()
        ->assertSee('Our Legacy in Textiles')
        ->assertSee('Our Story')
        ->assertSee('We sit between the mills of Zhejiang')
        ->assertSee('Mission')
        ->assertSee('Dependable access to Chinese textile capacity.')
        ->assertSee('Vision')
        ->assertSee('The partner global brands name first.')
        ->assertSee('15+')
        ->assertSee('50+')
        ->assertSee('500+');
});

test('the about page lists active core values in order', function () {
    CoreValue::query()->create(['title' => 'Integrity', 'body' => 'We quote what a mill can deliver.', 'icon' => 'shield-check', 'sort_order' => 0]);
    CoreValue::query()->create(['title' => 'Quality', 'body' => 'Documented inspection on every order.', 'icon' => 'check-badge', 'sort_order' => 1]);
    CoreValue::query()->create(['title' => 'Hidden Value', 'body' => 'Should not appear.', 'icon' => 'eye', 'is_active' => false]);

    $response = $this->get(route('about', absolute: false))->assertSuccessful();

    $response->assertSee('Core Values')
        ->assertSee('Integrity')
        ->assertSee('Quality')
        ->assertDontSee('Hidden Value');

    expect(strpos($response->getContent(), 'Integrity'))
        ->toBeLessThan(strpos($response->getContent(), 'Documented inspection'));
});

test('the about page omits core values when there are none', function () {
    $this->get(route('about', absolute: false))
        ->assertSuccessful()
        ->assertDontSee('Core Values');
});

test('the about page shows active testimonials only', function () {
    Testimonial::query()->create([
        'quote' => 'They turned a vague brief into three hangers in two weeks.',
        'author_name' => 'Client reference available on request',
        'author_title' => 'Head of Sourcing',
        'company' => 'Northbank Studio',
    ]);

    Testimonial::query()->create([
        'quote' => 'Withheld quote.',
        'author_name' => 'Someone',
        'company' => 'Draft Co',
        'is_active' => false,
    ]);

    $this->get(route('about', absolute: false))
        ->assertSuccessful()
        ->assertSee('What Our Clients Say')
        ->assertSee('three hangers in two weeks')
        ->assertSee('Head of Sourcing, Northbank Studio')
        ->assertDontSee('Withheld quote');
});

test('the about page never ships the trademark partner logo wall', function () {
    $content = $this->get(route('about', absolute: false))->assertSuccessful()->getContent();

    foreach (['Louis Vuitton', 'Gucci', 'Trusted Global Partners'] as $trademark) {
        expect($content)->not->toContain($trademark);
    }
});

test('the sourcing process page renders numbered steps in order', function () {
    ProcessStep::query()->create(['title' => 'Fabric Selection & Inquiry', 'body' => 'We start from your brief.', 'icon' => 'magnifying-glass', 'sort_order' => 0]);
    ProcessStep::query()->create(['title' => 'Factory Audit & Matching', 'body' => 'We match to audited mills.', 'icon' => 'clipboard-document-check', 'sort_order' => 1]);
    ProcessStep::query()->create(['title' => 'Retired Step', 'body' => 'Should not appear.', 'icon' => 'truck', 'is_active' => false]);

    $response = $this->get(route('sourcing-process', absolute: false))->assertSuccessful();

    $response->assertSee('Our Sourcing Process')
        ->assertSee('Fabric Selection &amp; Inquiry', escape: false)
        ->assertSee('Factory Audit &amp; Matching', escape: false)
        ->assertDontSee('Retired Step');

    expect(strpos($response->getContent(), 'We start from your brief.'))
        ->toBeLessThan(strpos($response->getContent(), 'We match to audited mills.'));
});

test('the quality page shows testing and inspection capability', function () {
    $this->get(route('quality', absolute: false))
        ->assertSuccessful()
        ->assertSee('Quality Control &amp; Compliance Standards', escape: false)
        ->assertSee('In-House Lab Testing')
        ->assertSee('On-Site Factory Inspections')
        ->assertSee('Colour fastness to light, washing and rubbing')
        ->assertSee('Final random inspection (FRI) at AQL 2.5');
});

test('the quality page hides certifications until one is activated', function () {
    Certification::query()->create([
        'name' => 'OEKO-TEX Standard 100',
        'description' => 'Tests finished textiles for harmful substances.',
    ]);

    $this->get(route('quality', absolute: false))
        ->assertSuccessful()
        ->assertDontSee('International Certifications')
        ->assertDontSee('OEKO-TEX Standard 100');
});

test('the quality page shows a certification once verified and activated', function () {
    Certification::query()->create([
        'name' => 'OEKO-TEX Standard 100',
        'standard_number' => '12.HCN.98765',
        'description' => 'Tests finished textiles for harmful substances.',
        'is_active' => true,
    ]);

    $this->get(route('quality', absolute: false))
        ->assertSuccessful()
        ->assertSee('International Certifications')
        ->assertSee('OEKO-TEX Standard 100')
        ->assertSee('12.HCN.98765');
});

test('the seeded certifications are all inactive so nothing is claimed by default', function () {
    $this->seed(ContentSeeder::class);

    expect(Certification::query()->count())->toBe(3)
        ->and(Certification::query()->where('is_active', true)->count())->toBe(0);

    $this->get(route('quality', absolute: false))
        ->assertSuccessful()
        ->assertDontSee('International Certifications');
});
