<?php

namespace App\Repositories;

use App\Models\Member;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class MemberRepository
{
    private const SORT_MAP = [
        'name' => 'last_name',
        'psca_number' => 'psca_number',
        'date_registered' => 'date_registered',
    ];

    public function findAll(int $perPage = 15, ?string $search = null, string $sortBy = 'date_registered', string $sortOrder = 'desc'): LengthAwarePaginator
    {
        $query = Member::query();

        if ($search) {
            $query->search($search);
        }

        $column = self::SORT_MAP[$sortBy] ?? 'date_registered';
        $direction = $sortOrder === 'asc' ? 'asc' : 'desc';

        return $query->orderBy($column, $direction)->paginate($perPage);
    }

    public function findById(int $id): ?Member
    {
        return Member::find($id);
    }

    public function create(array $data): Member
    {
        return Member::create($data);
    }

    public function update(Member $member, array $data): Member
    {
        $member->update($data);

        return $member->fresh();
    }

    public function delete(Member $member): void
    {
        $member->delete();
    }

    public function restore(int $id): ?Member
    {
        $member = Member::withTrashed()->find($id);

        if ($member) {
            $member->restore();
        }

        return $member;
    }
}
