<?php

namespace App\Enums;

enum InquiryType: string
{
    case SourcingInquiry = 'sourcing_inquiry';
    case SampleRequest = 'sample_request';
    case QuoteRequest = 'quote_request';

    public function label(): string
    {
        return match ($this) {
            self::SourcingInquiry => 'Sourcing Inquiry',
            self::SampleRequest => 'Sample Request',
            self::QuoteRequest => 'Quote Request',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case): array => [$case->value => $case->label()])
            ->all();
    }
}
