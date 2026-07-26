<?php

namespace App\Models;

use Database\Factories\FabricImageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class FabricImage extends Model
{
    /** @use HasFactory<FabricImageFactory> */
    use HasFactory;

    protected $guarded = ['id'];

    protected $attributes = [
        'is_primary' => false,
        'sort_order' => 0,
    ];

    /**
     * @return BelongsTo<Fabric, $this>
     */
    public function fabric(): BelongsTo
    {
        return $this->belongsTo(Fabric::class);
    }

    /**
     * Public URL for the stored image.
     */
    public function url(): string
    {
        return str_starts_with($this->path, 'http')
            ? $this->path
            : Storage::disk('public')->url($this->path);
    }

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
        ];
    }
}
