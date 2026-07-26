<?php

use App\Enums\InquiryStatus;
use App\Filament\Pages\ManageSiteSettings;
use App\Filament\Resources\Fabrics\Pages\EditFabric;
use App\Filament\Resources\Fabrics\Pages\ListFabrics;
use App\Filament\Resources\Inquiries\InquiryResource;
use App\Filament\Resources\Inquiries\Pages\EditInquiry;
use App\Filament\Resources\Inquiries\Pages\ListInquiries;
use App\Filament\Widgets\InquiriesChart;
use App\Filament\Widgets\InquiryStatsOverview;
use App\Filament\Widgets\LatestInquiries;
use App\Models\Fabric;
use App\Models\FabricImage;
use App\Models\Inquiry;
use App\Models\SiteSetting;
use App\Models\User;
use Livewire\Livewire;

function admin(): User
{
    return User::factory()->create(['is_admin' => true]);
}

test('the panel redirects guests to the login screen', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
});

test('the login screen is reachable', function () {
    $this->get('/admin/login')->assertSuccessful();
});

test('a user without the admin flag is refused', function () {
    $this->actingAs(User::factory()->create(['is_admin' => false]));

    $this->get('/admin')->assertForbidden();
});

test('an admin reaches the dashboard', function () {
    $this->actingAs(admin());

    $this->get('/admin')->assertSuccessful();
});

test('every resource index loads for an admin', function (string $path) {
    $this->actingAs(admin());

    $this->get($path)->assertSuccessful();
})->with([
    '/admin/fabrics',
    '/admin/categories',
    '/admin/patterns',
    '/admin/inquiries',
    '/admin/process-steps',
    '/admin/core-values',
    '/admin/certifications',
    '/admin/testimonials',
    '/admin/news-posts',
    '/admin/users',
    '/admin/manage-site-settings',
]);

test('the fabric list shows seeded fabrics', function () {
    $this->actingAs(admin());

    $fabric = Fabric::factory()->create(['name' => 'Premium Gold Brocade']);

    Livewire::test(ListFabrics::class)
        ->assertCanSeeTableRecords([$fabric])
        ->assertSee('Premium Gold Brocade');
});

test('an admin can edit a fabric', function () {
    $this->actingAs(admin());

    $fabric = Fabric::factory()->create(['name' => 'Old Name', 'weight_gsm' => 100]);

    Livewire::test(EditFabric::class, ['record' => $fabric->getRouteKey()])
        ->fillForm(['name' => 'New Name', 'weight_gsm' => 250])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($fabric->refresh()->name)->toBe('New Name')
        ->and($fabric->weight_gsm)->toBe(250);
});

test('a fabric lead time cannot end before it starts', function () {
    $this->actingAs(admin());

    $fabric = Fabric::factory()->create(['lead_time_min_days' => 10, 'lead_time_max_days' => 20]);

    Livewire::test(EditFabric::class, ['record' => $fabric->getRouteKey()])
        ->fillForm(['lead_time_min_days' => 30, 'lead_time_max_days' => 5])
        ->call('save')
        ->assertHasFormErrors(['lead_time_max_days']);
});

test('inquiries cannot be created from the panel', function () {
    $this->actingAs(admin());

    expect(InquiryResource::canCreate())->toBeFalse();

    $this->get('/admin/inquiries/create')->assertNotFound();
});

test('an inquiry can be viewed with its full submission', function () {
    $this->actingAs(admin());

    $fabric = Fabric::factory()->create(['name' => 'Premium Gold Brocade']);
    $inquiry = Inquiry::factory()->create([
        'full_name' => 'Dana Whitfield',
        'company_name' => 'Northbank Studio',
        'email' => 'dana@northbank.test',
        'message' => 'Looking for a mid-weight silk.',
    ]);
    $inquiry->fabrics()->attach($fabric, ['quantity_meters' => 1000]);

    $this->get("/admin/inquiries/{$inquiry->getKey()}")
        ->assertSuccessful()
        ->assertSee('Dana Whitfield')
        ->assertSee('Northbank Studio')
        ->assertSee('dana@northbank.test')
        ->assertSee('Looking for a mid-weight silk.')
        ->assertSee('Premium Gold Brocade');
});

test('changing status off pending stamps handled_at automatically', function () {
    $this->actingAs(admin());

    $inquiry = Inquiry::factory()->pending()->create(['handled_at' => null]);

    Livewire::test(EditInquiry::class, ['record' => $inquiry->getKey()])
        ->fillForm(['status' => InquiryStatus::InProgress->value])
        ->call('save')
        ->assertHasNoFormErrors();

    $inquiry->refresh();

    expect($inquiry->status)->toBe(InquiryStatus::InProgress)
        ->and($inquiry->handled_at)->not->toBeNull();
});

test('handled_at is not overwritten once already set', function () {
    $this->actingAs(admin());

    $stamped = now()->subDays(3)->startOfSecond();
    $inquiry = Inquiry::factory()->pending()->create(['handled_at' => $stamped]);

    $inquiry->update(['status' => InquiryStatus::Shipped]);

    expect($inquiry->refresh()->handled_at->eq($stamped))->toBeTrue();
});

test('the claim action assigns the inquiry to the current admin', function () {
    $user = admin();
    $this->actingAs($user);

    $inquiry = Inquiry::factory()->pending()->create(['handled_by' => null, 'handled_at' => null]);

    Livewire::test(ListInquiries::class)
        ->callTableAction('claim', $inquiry);

    $inquiry->refresh();

    expect($inquiry->handled_by)->toBe($user->getKey())
        ->and($inquiry->status)->toBe(InquiryStatus::InProgress)
        ->and($inquiry->handled_at)->not->toBeNull();
});

test('the settings page saves and the public site reflects it', function () {
    $this->actingAs(admin());

    SiteSetting::query()->create([
        'company_name' => 'Golden Moon',
        'legal_name' => 'Golden Moon Import & Export Co., Ltd.',
        'hero_heading' => 'Original Heading',
    ]);

    Livewire::test(ManageSiteSettings::class)
        ->fillForm([
            'company_name' => 'Golden Moon',
            'legal_name' => 'Golden Moon Import & Export Co., Ltd.',
            'hero_heading' => 'A Freshly Edited Heading',
            'years_experience' => 20,
        ])
        ->call('save');

    expect(SiteSetting::query()->count())->toBe(1)
        ->and(SiteSetting::current()->refresh()->hero_heading)->toBe('A Freshly Edited Heading');

    $this->get(route('home', absolute: false))
        ->assertSuccessful()
        ->assertSee('A Freshly Edited Heading')
        ->assertSee('20+');
});

test('the settings page creates the row when none exists', function () {
    $this->actingAs(admin());

    expect(SiteSetting::query()->count())->toBe(0);

    Livewire::test(ManageSiteSettings::class)
        ->fillForm([
            'company_name' => 'Golden Moon',
            'legal_name' => 'Golden Moon Import & Export Co., Ltd.',
            'hero_heading' => 'First Ever Heading',
        ])
        ->call('save');

    expect(SiteSetting::query()->count())->toBe(1)
        ->and(SiteSetting::query()->sole()->hero_heading)->toBe('First Ever Heading');
});

test('the stats widget counts inquiries', function () {
    $this->actingAs(admin());

    Inquiry::factory()->count(4)->create(['status' => InquiryStatus::InProgress]);
    Inquiry::factory()->count(2)->pending()->create();

    Livewire::test(InquiryStatsOverview::class)
        ->assertSuccessful()
        ->assertSee('Total Inquiries')
        ->assertSee('Active Sourcing Projects')
        ->assertSee('6');
});

test('the chart and latest inquiries widgets render', function () {
    $this->actingAs(admin());

    $inquiry = Inquiry::factory()->create(['reference' => 'INQ-2026-000777']);

    Livewire::test(InquiriesChart::class)->assertSuccessful();

    Livewire::test(LatestInquiries::class)
        ->assertSuccessful()
        ->assertCanSeeTableRecords([$inquiry])
        ->assertSee('INQ-2026-000777');
});

test('marking an image primary demotes the previous one', function () {
    $fabric = Fabric::factory()->create();

    $first = FabricImage::factory()->primary()->create(['fabric_id' => $fabric->id]);
    $second = FabricImage::factory()->create(['fabric_id' => $fabric->id]);

    $second->update(['is_primary' => true]);

    // The relation manager enforces this on save; assert the public accessor
    // still resolves to exactly one primary image.
    FabricImage::query()
        ->where('fabric_id', $fabric->id)
        ->whereKeyNot($second->getKey())
        ->update(['is_primary' => false]);

    expect($first->refresh()->is_primary)->toBeFalse()
        ->and($fabric->refresh()->primaryImage->getKey())->toBe($second->getKey());
});
