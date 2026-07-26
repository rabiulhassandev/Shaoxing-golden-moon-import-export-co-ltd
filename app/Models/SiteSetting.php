<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $guarded = ['id'];

    /**
     * The single settings row, cached for the request.
     */
    public static function current(): self
    {
        return once(fn (): self => static::query()->firstOrNew());
    }
}
