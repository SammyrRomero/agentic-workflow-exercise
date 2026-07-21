<?php

namespace App\Models;

use Database\Factories\MemberFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    /** @use HasFactory<MemberFactory> */
    use HasFactory;

    use SoftDeletes;

    protected $fillable = [
        'psca_number',
        'osca_number',
        'osca_date_issued',
        'philsys_number',
        'rrn',
        'first_name',
        'middle_name',
        'last_name',
        'birthdate',
        'gender',
        'civil_status',
        'address',
        'contact_number',
        'date_registered',
        'status',
    ];

    protected $appends = [
        'age',
    ];

    protected function casts(): array
    {
        return [
            'birthdate' => 'date:Y-m-d',
            'date_registered' => 'datetime',
            'osca_date_issued' => 'date:Y-m-d',
        ];
    }

    public function getAgeAttribute(): int
    {
        return $this->birthdate->age;
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function benefits(): HasMany
    {
        return $this->hasMany(Benefit::class);
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        return $query->where('psca_number', 'like', "%{$term}%")
            ->orWhere('osca_number', 'like', "%{$term}%")
            ->orWhere('first_name', 'like', "%{$term}%")
            ->orWhere('last_name', 'like', "%{$term}%");
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('status', 'inactive');
    }

    public function scopeDeceased(Builder $query): Builder
    {
        return $query->where('status', 'deceased');
    }
}
