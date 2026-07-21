<?php

namespace App\Services;

use App\Models\Benefit;
use App\Repositories\BenefitRepository;
use Illuminate\Database\Eloquent\Collection;

class BenefitService
{
    public function __construct(
        private readonly BenefitRepository $benefitRepository,
    ) {}

    public function getMemberBenefits(int $memberId): Collection
    {
        return $this->benefitRepository->findByMember($memberId);
    }

    public function find(int $id): ?Benefit
    {
        return $this->benefitRepository->findById($id);
    }

    public function record(array $data, int $recordedBy): Benefit
    {
        $data['recorded_by'] = $recordedBy;

        return $this->benefitRepository->create($data);
    }

    public function update(Benefit $benefit, array $data): Benefit
    {
        return $this->benefitRepository->update($benefit, $data);
    }

    public function delete(Benefit $benefit): void
    {
        $this->benefitRepository->delete($benefit);
    }

    public function getTotalCount(int $memberId): int
    {
        return $this->benefitRepository->getTotalCount($memberId);
    }

    public function getTotalValue(int $memberId): ?string
    {
        return $this->benefitRepository->getTotalValue($memberId);
    }
}
