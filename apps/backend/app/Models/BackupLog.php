<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property-read int $id
 * @property string $filename
 * @property string $file_path
 * @property int|null $file_size
 * @property string $type
 * @property string $status
 * @property int $initiated_by
 * @property string|null $error_message
 * @property-read Carbon $created_at
 * @property-read User $initiator
 */
class BackupLog extends Model
{
    protected $fillable = ['filename', 'file_path', 'file_size', 'type', 'status', 'initiated_by', 'error_message'];

    /** @return BelongsTo<User, $this> */
    public function initiator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'initiated_by');
    }

    /** @param Builder<$this> $query */
    public function scopeStatus(Builder $query, string $status): void
    {
        $query->where('status', $status);
    }

    /** @param Builder<$this> $query */
    public function scopeSuccessful(Builder $query): void
    {
        $query->where('status', 'success');
    }

    /** @param Builder<$this> $query */
    public function scopeInProgress(Builder $query): void
    {
        $query->where('status', 'in_progress');
    }

    /** @param Builder<$this> $query */
    public function scopeBackups(Builder $query): void
    {
        $query->where('type', 'backup');
    }

    /** @param Builder<$this> $query */
    public function scopeRestores(Builder $query): void
    {
        $query->where('type', 'restore');
    }
}
