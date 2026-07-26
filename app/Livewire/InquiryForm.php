<?php

namespace App\Livewire;

use App\Enums\InquiryType;
use App\Models\Category;
use App\Models\Fabric;
use App\Models\Inquiry;
use App\Support\QuoteBasket;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Component;

class InquiryForm extends Component
{
    /** Sentinel for the "Custom Order" option, which is not a real category. */
    public const CUSTOM_ORDER = 'custom';

    private const MAX_PER_HOUR = 5;

    public int $step = 1;

    public string $fullName = '';

    public string $companyName = '';

    public string $email = '';

    public string $countryRegion = '';

    public string $fabricInterest = '';

    public string $estimatedVolumeMeters = '';

    public string $message = '';

    public bool $consent = false;

    /** Slug passed in from a "Request Sample" link. */
    public ?string $fabric = null;

    public function mount(?string $fabric = null): void
    {
        $this->fabric = $fabric;

        if ($this->requestedFabric) {
            $this->fabricInterest = (string) $this->requestedFabric->category_id;
            $this->message = "I would like to request a sample of {$this->requestedFabric->name}.";
        }
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    protected function rules(): array
    {
        return [
            'fullName' => ['required', 'string', 'max:255'],
            'companyName' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'countryRegion' => ['required', 'string', 'max:255'],
            'fabricInterest' => ['required', 'string'],
            'estimatedVolumeMeters' => ['nullable', 'numeric', 'integer', 'min:1', 'max:100000000'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'consent' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'fullName' => 'full name',
            'companyName' => 'company name',
            'countryRegion' => 'country or region',
            'fabricInterest' => 'fabric interest',
            'estimatedVolumeMeters' => 'estimated order volume',
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'consent.accepted' => 'Please confirm you agree to the privacy policy and terms.',
        ];
    }

    /**
     * @return list<string>
     */
    private function fieldsForStep(int $step): array
    {
        return match ($step) {
            1 => ['fullName', 'companyName', 'email', 'countryRegion'],
            default => ['fabricInterest', 'estimatedVolumeMeters', 'message', 'consent'],
        };
    }

    public function nextStep(): void
    {
        $this->validate(
            collect($this->rules())->only($this->fieldsForStep(1))->all()
        );

        $this->step = 2;
    }

    public function previousStep(): void
    {
        $this->step = 1;
    }

    #[Computed]
    public function requestedFabric(): ?Fabric
    {
        if ($this->fabric === null) {
            return null;
        }

        return Fabric::query()->active()->where('slug', $this->fabric)->first();
    }

    #[Computed]
    public function basketFabrics()
    {
        return app(QuoteBasket::class)->fabrics();
    }

    public function submit(QuoteBasket $basket): void
    {
        $this->validate();

        $this->assertWithinRateLimit();

        $isCustomOrder = $this->fabricInterest === self::CUSTOM_ORDER;

        $fabricIds = $this->fabricIdsToAttach($basket);

        $inquiry = Inquiry::query()->create([
            'reference' => Inquiry::nextReference(),
            'type' => $this->resolveType($fabricIds),
            'full_name' => $this->fullName,
            'company_name' => $this->companyName,
            'email' => $this->email,
            'country_region' => $this->countryRegion,
            'fabric_interest_id' => $isCustomOrder ? null : (int) $this->fabricInterest,
            'is_custom_order' => $isCustomOrder,
            'estimated_volume_meters' => $this->estimatedVolumeMeters === ''
                ? null
                : (int) $this->estimatedVolumeMeters,
            'message' => $this->message,
            'consented_at' => now(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        if ($fabricIds !== []) {
            $inquiry->fabrics()->attach($fabricIds);
        }

        $basket->clear();

        session()->flash('inquiry_reference', $inquiry->reference);

        $this->redirectRoute('inquiry.thanks', navigate: true);
    }

    /**
     * @return list<int>
     */
    private function fabricIdsToAttach(QuoteBasket $basket): array
    {
        $ids = $basket->fabrics()->pluck('id')->all();

        if ($this->requestedFabric && ! in_array($this->requestedFabric->getKey(), $ids, true)) {
            $ids[] = $this->requestedFabric->getKey();
        }

        /** @var list<int> $ids */
        return array_values($ids);
    }

    /**
     * @param  list<int>  $fabricIds
     */
    private function resolveType(array $fabricIds): InquiryType
    {
        return match (true) {
            $this->requestedFabric !== null => InquiryType::SampleRequest,
            count($fabricIds) > 0 => InquiryType::QuoteRequest,
            default => InquiryType::SourcingInquiry,
        };
    }

    /**
     * Public form: cap submissions so it cannot be used as a spam relay.
     */
    private function assertWithinRateLimit(): void
    {
        $key = 'inquiry-form:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, self::MAX_PER_HOUR)) {
            throw ValidationException::withMessages([
                'message' => 'You have sent several inquiries recently. Please email us directly instead.',
            ]);
        }

        RateLimiter::hit($key, 3600);
    }

    public function render(): View
    {
        return view('livewire.inquiry-form', [
            'categories' => Category::query()->active()->ordered()->get(),
        ]);
    }
}
