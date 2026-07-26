<?php

namespace App\Models;

use App\Enums\InquiryStatus;
use App\Enums\InquiryType;
use Database\Factories\InquiryFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Inquiry extends Model
{
    /** @use HasFactory<InquiryFactory> */
    use HasFactory;

    protected $guarded = ['id'];

    protected $attributes = [
        'is_custom_order' => false,
        'status' => InquiryStatus::Pending->value,
    ];

    /**
     * Fabric family the buyer selected on the inquiry form.
     *
     * @return BelongsTo<Category, $this>
     */
    public function fabricInterest(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'fabric_interest_id');
    }

    /**
     * Fabrics added to the quote basket alongside this inquiry.
     *
     * @return BelongsToMany<Fabric, $this>
     */
    public function fabrics(): BelongsToMany
    {
        return $this->belongsToMany(Fabric::class)->withPivot('quantity_meters')->withTimestamps();
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    /**
     * @param  Builder<$this>  $query
     * @return Builder<$this>
     */
    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereIn('status', [InquiryStatus::Pending, InquiryStatus::InProgress]);
    }

    /**
     * @param  Builder<$this>  $query
     * @return Builder<$this>
     */
    public function scopeOfType(Builder $query, InquiryType $type): Builder
    {
        return $query->where('type', $type);
    }

    /**
     * Sequential, human-quotable reference, e.g. INQ-2026-000042.
     */
    public static function nextReference(): string
    {
        $year = now()->year;
        $sequence = static::whereYear('created_at', $year)->count() + 1;

        return sprintf('INQ-%d-%06d', $year, $sequence);
    }

    protected function casts(): array
    {
        return [
            'type' => InquiryType::class,
            'status' => InquiryStatus::class,
            'is_custom_order' => 'boolean',
            'consented_at' => 'datetime',
            'handled_at' => 'datetime',
        ];
    }
}
