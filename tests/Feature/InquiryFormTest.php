<?php

use App\Enums\InquiryType;
use App\Livewire\InquiryForm;
use App\Models\Category;
use App\Models\Fabric;
use App\Models\Inquiry;
use App\Support\QuoteBasket;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;

beforeEach(function () {
    RateLimiter::clear('inquiry-form:127.0.0.1');

    $this->silk = Category::factory()->create(['name' => 'Silk', 'slug' => 'silk']);
});

/**
 * Fills step one with valid values and advances.
 */
function completeStepOne(?Testable $component = null)
{
    return ($component ?? Livewire::test(InquiryForm::class))
        ->set('fullName', 'Dana Whitfield')
        ->set('companyName', 'Northbank Studio')
        ->set('email', 'dana@northbank.test')
        ->set('countryRegion', 'United Kingdom')
        ->call('nextStep');
}

test('it starts on step one', function () {
    Livewire::test(InquiryForm::class)
        ->assertSet('step', 1)
        ->assertSee('Step 1: Details');
});

test('step one will not advance while incomplete', function () {
    Livewire::test(InquiryForm::class)
        ->call('nextStep')
        ->assertHasErrors(['fullName', 'companyName', 'email', 'countryRegion'])
        ->assertSet('step', 1);
});

test('it rejects a malformed email', function () {
    Livewire::test(InquiryForm::class)
        ->set('fullName', 'Dana Whitfield')
        ->set('companyName', 'Northbank Studio')
        ->set('email', 'not-an-email')
        ->set('countryRegion', 'United Kingdom')
        ->call('nextStep')
        ->assertHasErrors(['email' => 'email'])
        ->assertSet('step', 1);
});

test('a complete step one advances, and back returns', function () {
    completeStepOne()
        ->assertHasNoErrors()
        ->assertSet('step', 2)
        ->call('previousStep')
        ->assertSet('step', 1);
});

test('step two requires interest, message and consent', function () {
    completeStepOne()
        ->call('submit')
        ->assertHasErrors(['fabricInterest', 'message', 'consent'])
        ->assertSet('step', 2);

    expect(Inquiry::query()->count())->toBe(0);
});

test('it submits a complete inquiry and records every field', function () {
    completeStepOne()
        ->set('fabricInterest', (string) $this->silk->id)
        ->set('estimatedVolumeMeters', '5000')
        ->set('message', 'Looking for a mid-weight silk for a resort capsule.')
        ->set('consent', true)
        ->call('submit')
        ->assertHasNoErrors()
        ->assertRedirect(route('inquiry.thanks', absolute: false));

    $inquiry = Inquiry::query()->sole();

    expect($inquiry->full_name)->toBe('Dana Whitfield')
        ->and($inquiry->company_name)->toBe('Northbank Studio')
        ->and($inquiry->email)->toBe('dana@northbank.test')
        ->and($inquiry->country_region)->toBe('United Kingdom')
        ->and($inquiry->fabric_interest_id)->toBe($this->silk->id)
        ->and($inquiry->is_custom_order)->toBeFalse()
        ->and($inquiry->estimated_volume_meters)->toBe(5000)
        ->and($inquiry->type)->toBe(InquiryType::SourcingInquiry)
        ->and($inquiry->reference)->toStartWith('INQ-'.now()->year)
        ->and($inquiry->consented_at)->not->toBeNull()
        ->and($inquiry->ip_address)->not->toBeNull();
});

test('consent is stored as a timestamp, not just a flag', function () {
    completeStepOne()
        ->set('fabricInterest', (string) $this->silk->id)
        ->set('message', 'A message long enough to pass validation.')
        ->set('consent', true)
        ->call('submit');

    expect(Inquiry::query()->sole()->consented_at)->toBeInstanceOf(Carbon::class);
});

test('an empty volume is stored as null rather than zero', function () {
    completeStepOne()
        ->set('fabricInterest', (string) $this->silk->id)
        ->set('message', 'A message long enough to pass validation.')
        ->set('consent', true)
        ->call('submit');

    expect(Inquiry::query()->sole()->estimated_volume_meters)->toBeNull();
});

test('a custom order stores no category and flags itself', function () {
    completeStepOne()
        ->set('fabricInterest', InquiryForm::CUSTOM_ORDER)
        ->set('message', 'We need a bespoke coated canvas developing.')
        ->set('consent', true)
        ->call('submit')
        ->assertHasNoErrors();

    $inquiry = Inquiry::query()->sole();

    expect($inquiry->is_custom_order)->toBeTrue()
        ->and($inquiry->fabric_interest_id)->toBeNull();
});

test('the reference is flashed for the thank you page', function () {
    completeStepOne()
        ->set('fabricInterest', (string) $this->silk->id)
        ->set('message', 'A message long enough to pass validation.')
        ->set('consent', true)
        ->call('submit');

    expect(session('inquiry_reference'))->toBe(Inquiry::query()->sole()->reference);
});

test('arriving from a request sample link prefills and becomes a sample request', function () {
    $fabric = Fabric::factory()->create([
        'name' => 'Premium Gold Brocade',
        'slug' => 'premium-gold-brocade',
        'category_id' => $this->silk->id,
    ]);

    $component = Livewire::test(InquiryForm::class, ['fabric' => $fabric->slug])
        ->assertSet('fabricInterest', (string) $this->silk->id)
        ->assertSee('Premium Gold Brocade');

    completeStepOne($component)
        ->set('consent', true)
        ->call('submit')
        ->assertHasNoErrors();

    $inquiry = Inquiry::query()->sole();

    expect($inquiry->type)->toBe(InquiryType::SampleRequest)
        ->and($inquiry->fabrics->pluck('id')->all())->toBe([$fabric->id]);
});

test('an unknown fabric slug is ignored rather than fatal', function () {
    Livewire::test(InquiryForm::class, ['fabric' => 'does-not-exist'])
        ->assertSet('fabricInterest', '')
        ->assertSuccessful();
});

test('basket fabrics are attached and the basket is emptied', function () {
    $first = Fabric::factory()->create(['category_id' => $this->silk->id]);
    $second = Fabric::factory()->create(['category_id' => $this->silk->id]);

    $basket = app(QuoteBasket::class);
    $basket->add($first->id);
    $basket->add($second->id);

    completeStepOne()
        ->set('fabricInterest', (string) $this->silk->id)
        ->set('message', 'Please quote the fabrics on my list.')
        ->set('consent', true)
        ->call('submit')
        ->assertHasNoErrors();

    $inquiry = Inquiry::query()->sole();

    expect($inquiry->fabrics->pluck('id')->sort()->values()->all())
        ->toBe(collect([$first->id, $second->id])->sort()->values()->all())
        ->and($inquiry->type)->toBe(InquiryType::QuoteRequest)
        ->and(app(QuoteBasket::class)->isEmpty())->toBeTrue();
});

test('it caps submissions per ip address', function () {
    foreach (range(1, 5) as $i) {
        Livewire::test(InquiryForm::class)
            ->set('fullName', 'Dana Whitfield')
            ->set('companyName', 'Northbank Studio')
            ->set('email', "dana{$i}@northbank.test")
            ->set('countryRegion', 'United Kingdom')
            ->call('nextStep')
            ->set('fabricInterest', (string) $this->silk->id)
            ->set('message', 'A message long enough to pass validation.')
            ->set('consent', true)
            ->call('submit')
            ->assertHasNoErrors();
    }

    expect(Inquiry::query()->count())->toBe(5);

    completeStepOne()
        ->set('fabricInterest', (string) $this->silk->id)
        ->set('message', 'A sixth message, which should be refused.')
        ->set('consent', true)
        ->call('submit')
        ->assertHasErrors('message');

    expect(Inquiry::query()->count())->toBe(5);
});

test('references stay unique across submissions', function () {
    foreach (range(1, 3) as $i) {
        Livewire::test(InquiryForm::class)
            ->set('fullName', 'Dana Whitfield')
            ->set('companyName', 'Northbank Studio')
            ->set('email', "dana{$i}@northbank.test")
            ->set('countryRegion', 'United Kingdom')
            ->call('nextStep')
            ->set('fabricInterest', (string) $this->silk->id)
            ->set('message', 'A message long enough to pass validation.')
            ->set('consent', true)
            ->call('submit');
    }

    expect(Inquiry::query()->pluck('reference')->unique())->toHaveCount(3);
});

test('the contact page renders the form and honours the fabric parameter', function () {
    $fabric = Fabric::factory()->create(['slug' => 'premium-gold-brocade', 'name' => 'Premium Gold Brocade']);

    $this->get(route('contact', ['fabric' => $fabric->slug], absolute: false))
        ->assertSuccessful()
        ->assertSeeLivewire(InquiryForm::class)
        ->assertSee('Global Inquiry Form')
        ->assertSee('Premium Gold Brocade');
});

test('the thank you page shows the reference when one was flashed', function () {
    $this->withSession(['inquiry_reference' => 'INQ-2026-000042'])
        ->get(route('inquiry.thanks', absolute: false))
        ->assertSuccessful()
        ->assertSee('INQ-2026-000042');
});
