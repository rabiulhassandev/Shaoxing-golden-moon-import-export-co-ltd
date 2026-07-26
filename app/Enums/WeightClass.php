<?php

namespace App\Enums;

enum WeightClass: string
{
    case Light = 'light';
    case Medium = 'medium';
    case Heavy = 'heavy';

    public function label(): string
    {
        return match ($this) {
            self::Light => 'Light',
            self::Medium => 'Medium',
            self::Heavy => 'Heavy',
        };
    }

    /**
     * Indicative GSM range used to describe the class to buyers.
     */
    public function gsmRange(): string
    {
        return match ($this) {
            self::Light => 'Up to 120 gsm',
            self::Medium => '120-220 gsm',
            self::Heavy => 'Over 220 gsm',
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
