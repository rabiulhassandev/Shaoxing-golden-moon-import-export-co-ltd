<?php

namespace App\Models;

use App\Enums\WeightClass;
use Database\Factories\FabricFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Fabric extends Model
{
    /** @use HasFactory<FabricFactory> */
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    protected $attributes = [
        'is_featured' => false,
        'is_active' => true,
        'sort_order' => 0,
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return BelongsTo<Pattern, $this>
     */
    public function pattern(): BelongsTo
    {
        return $this->belongsTo(Pattern::class);
    }

    /**
     * @return HasMany<FabricImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(FabricImage::class)->orderBy('sort_order');
    }

    /**
     * @return HasOne<FabricImage, $this>
     */
    public function primaryImage(): HasOne
    {
        return $this->hasOne(FabricImage::class)->where('is_primary', true);
    }

    /**
     * @return BelongsToMany<Inquiry, $this>
     */
    public function inquiries(): BelongsToMany
    {
        return $this->belongsToMany(Inquiry::class)->withPivot('quantity_meters')->withTimestamps();
    }

    /**
     * @param  Builder<$this>  $query
     * @return Builder<$this>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @param  Builder<$this>  $query
     * @return Builder<$this>
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    /**
     * @param  Builder<$this>  $query
     * @return Builder<$this>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /**
     * Formatted lead time range, e.g. "15-20 Days".
     */
    public function leadTime(): string
    {
        return $this->lead_time_min_days === $this->lead_time_max_days
            ? "{$this->lead_time_min_days} Days"
            : "{$this->lead_time_min_days}-{$this->lead_time_max_days} Days";
    }

    /**
     * Single-line summary used on catalog cards.
     */
    public function specSummary(): string
    {
        return "{$this->composition}, {$this->weight_gsm}gsm";
    }

    protected function casts(): array
    {
        return [
            'weight_class' => WeightClass::class,
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
