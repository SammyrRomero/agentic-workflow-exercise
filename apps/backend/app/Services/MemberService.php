<?php

namespace App\Services;

use App\Models\Member;
use App\Repositories\MemberRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class MemberService
{
    public function __construct(
        private readonly MemberRepository $memberRepository,
    ) {}

    public function findAll(int $perPage = 15, ?string $search = null, string $sortBy = 'date_registered', string $sortOrder = 'desc'): LengthAwarePaginator
    {
        return $this->memberRepository->findAll($perPage, $search, $sortBy, $sortOrder);
    }

    public function find(int $id): ?Member
    {
        return $this->memberRepository->findById($id);
    }

    public function create(array $data): Member
    {
        return $this->memberRepository->create($data);
    }

    public function update(Member $member, array $data): Member
    {
        return $this->memberRepository->update($member, $data);
    }

    public function delete(Member $member): void
    {
        $this->memberRepository->delete($member);
    }

    public function restore(int $id): ?Member
    {
        return $this->memberRepository->restore($id);
    }
}
