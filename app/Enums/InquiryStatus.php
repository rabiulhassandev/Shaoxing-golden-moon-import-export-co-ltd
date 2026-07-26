<?php

namespace App\Enums;

enum InquiryStatus: string
{
    case Pending = 'pending';
    case InProgress = 'in_progress';
    case Shipped = 'shipped';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::InProgress => 'In Progress',
            self::Shipped => 'Shipped',
            self::Closed => 'Closed',
        };
    }

    /**
     * Badge colour used by the admin panel, matching the Stitch dashboard.
     */
    public function color(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::InProgress => 'info',
            self::Shipped => 'success',
            self::Closed => 'gray',
        };
    }

    public function isOpen(): bool
    {
        return in_array($this, [self::Pending, self::InProgress], strict: true);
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
