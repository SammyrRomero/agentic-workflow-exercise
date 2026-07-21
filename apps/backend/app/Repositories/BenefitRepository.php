<?php

namespace App\Repositories;

use App\Models\Benefit;
use Illuminate\Database\Eloquent\Collection;

class BenefitRepository
{
    public function findByMember(int $memberId): Collection
    {
        return Benefit::with(['benefitType:id,name', 'recorder:id,name'])
            ->forMember($memberId)
            ->get();
    }

    public function findById(int $id): ?Benefit
    {
        return Benefit::with(['benefitType:id,name', 'recorder:id,name'])->find($id);
    }

    public function create(array $data): Benefit
    {
        return Benefit::create($data);
    }

    public function update(Benefit $benefit, array $data): Benefit
    {
        $benefit->update($data);

        return $benefit->fresh()->load(['benefitType:id,name', 'recorder:id,name']);
    }

    public function delete(Benefit $benefit): void
    {
        $benefit->delete();
    }

    public function getTotalCount(int $memberId): int
    {
        return Benefit::where('member_id', $memberId)->count();
    }

    public function getTotalValue(int $memberId): ?string
    {
        return Benefit::where('member_id', $memberId)
            ->whereNotNull('benefit_value')
            ->sum('benefit_value');
    }
}
