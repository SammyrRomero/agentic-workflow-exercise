<?php

namespace App\Services;

use App\Models\BenefitType;
use App\Repositories\BenefitTypeRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class BenefitTypeService
{
    public function __construct(
        private readonly BenefitTypeRepository $benefitTypeRepository,
    ) {}

    public function findAll(int $perPage = 20, ?string $search = null): LengthAwarePaginator
    {
        return $this->benefitTypeRepository->findAll($perPage, $search);
    }

    public function find(int $id): ?BenefitType
    {
        return $this->benefitTypeRepository->findById($id);
    }

    public function create(array $data): BenefitType
    {
        return $this->benefitTypeRepository->create($data);
    }

    public function update(BenefitType $benefitType, array $data): BenefitType
    {
        return $this->benefitTypeRepository->update($benefitType, $data);
    }

    public function delete(BenefitType $benefitType): array
    {
        if ($this->benefitTypeRepository->hasBenefits($benefitType)) {
            $this->benefitTypeRepository->update($benefitType, ['is_active' => false]);

            return [
                'deactivated' => true,
                'message' => 'Benefit type has been deactivated because it is referenced by existing benefit records.',
                'benefit_type' => $benefitType->fresh(),
            ];
        }

        $this->benefitTypeRepository->delete($benefitType);

        return [
            'deactivated' => false,
            'message' => 'Benefit type deleted successfully.',
        ];
    }
}
