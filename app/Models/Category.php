<?php

namespace App\Models;

use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory;

    protected $guarded = ['id'];

    protected $attributes = [
        'is_browsable' => true,
        'is_active' => true,
        'sort_order' => 0,
    ];

    /**
     * @return HasMany<Fabric, $this>
     */
    public function fabrics(): HasMany
    {
        return $this->hasMany(Fabric::class);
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
     * Categories offered as catalog filters, as opposed to inquiry-only options.
     *
     * @param  Builder<$this>  $query
     * @return Builder<$this>
     */
    public function scopeBrowsable(Builder $query): Builder
    {
        return $query->where('is_browsable', true);
    }

    /**
     * @param  Builder<$this>  $query
     * @return Builder<$this>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    protected function casts(): array
    {
        return [
            'is_browsable' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
