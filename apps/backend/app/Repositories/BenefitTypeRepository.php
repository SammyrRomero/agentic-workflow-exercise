<?php

namespace App\Repositories;

use App\Models\BenefitType;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class BenefitTypeRepository
{
    public function findAll(int $perPage = 20, ?string $search = null): LengthAwarePaginator
    {
        $query = BenefitType::query();

        if ($search) {
            $query->search($search);
        }

        return $query->orderBy('name')->paginate($perPage);
    }

    public function findById(int $id): ?BenefitType
    {
        return BenefitType::find($id);
    }

    public function create(array $data): BenefitType
    {
        return BenefitType::create($data);
    }

    public function update(BenefitType $benefitType, array $data): BenefitType
    {
        $benefitType->update($data);

        return $benefitType->fresh();
    }

    public function delete(BenefitType $benefitType): void
    {
        $benefitType->delete();
    }

    public function hasBenefits(BenefitType $benefitType): bool
    {
        return $benefitType->benefits()->exists();
    }
}
