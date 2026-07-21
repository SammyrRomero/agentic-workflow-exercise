<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property-read int $id
 * @property string $key
 * @property string|null $value
 * @property string $group
 * @property string|null $description
 * @property-read Carbon $created_at
 * @property-read Carbon $updated_at
 */
class Setting extends Model
{
    protected $fillable = ['key', 'value', 'group', 'description'];

    /** @param Builder<$this> $query */
    public function scopeKey(Builder $query, string $key): void
    {
        $query->where('key', $key);
    }
}
