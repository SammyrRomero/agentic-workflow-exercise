<?php

namespace App\Models;

use Database\Factories\BenefitFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Benefit extends Model
{
    /** @use HasFactory<BenefitFactory> */
    use HasFactory;

    protected $fillable = [
        'member_id',
        'benefit_type_id',
        'benefit_value',
        'release_date',
        'remarks',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'release_date' => 'date:Y-m-d',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function benefitType(): BelongsTo
    {
        return $this->belongsTo(BenefitType::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function scopeForMember(Builder $query, int $memberId): Builder
    {
        return $query->where('member_id', $memberId)
            ->orderBy('release_date', 'desc')
            ->orderBy('created_at', 'desc');
    }
}
