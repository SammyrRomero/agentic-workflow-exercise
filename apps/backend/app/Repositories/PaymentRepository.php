<?php

namespace App\Repositories;

use App\Models\Payment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PaymentRepository
{
    /** @param array<string, mixed> $data */
    public function create(array $data): Payment
    {
        return Payment::create($data);
    }

    /** @return LengthAwarePaginator<int, Payment> */
    public function getByMember(int $memberId, int $perPage = 20, ?int $year = null, ?int $month = null): LengthAwarePaginator
    {
        $query = Payment::with('recorder:id,name')
            ->forMember($memberId);

        if ($year) {
            $query->forYear($year);
        }

        if ($month) {
            $query->where('payment_month', $month);
        }

        return $query->orderBy('payment_year', 'desc')
            ->orderBy('payment_month', 'desc')
            ->paginate($perPage);
    }

    public function getRunningTotal(int $memberId): string
    {
        return Payment::forMember($memberId)
            ->sum('amount');
    }

    /** @return array<int, array{month: int, year: int}> */
    public function getPaidMonths(int $memberId): array
    {
        return Payment::forMember($memberId)
            ->select('payment_month', 'payment_year')
            ->get()
            ->map(fn ($p) => ['month' => $p->payment_month, 'year' => $p->payment_year])
            ->toArray();
    }

    /** @return LengthAwarePaginator<int, Payment> */
    public function search(
        int $perPage = 20,
        ?int $year = null,
        ?int $month = null,
        ?string $memberName = null,
        ?string $memberNumber = null,
        ?string $dateFrom = null,
        ?string $dateTo = null,
    ): LengthAwarePaginator {
        $query = Payment::with([
            'member:id,psca_number,first_name,middle_name,last_name,birthdate',
            'recorder:id,name',
        ]);

        if ($year) {
            $query->forYear($year);
        }

        if ($month) {
            $query->where('payment_month', $month);
        }

        if ($memberName) {
            $query->whereHas('member', function ($q) use ($memberName) {
                $q->where('first_name', 'like', "%{$memberName}%")
                    ->orWhere('last_name', 'like', "%{$memberName}%")
                    ->orWhereRaw("CONCAT(first_name, ' ', last_name) like ?", ["%{$memberName}%"]);
            });
        }

        if ($memberNumber) {
            $query->whereHas('member', function ($q) use ($memberNumber) {
                $q->where('psca_number', 'like', "%{$memberNumber}%");
            });
        }

        if ($dateFrom) {
            $query->where('recorded_at', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->where('recorded_at', '<=', $dateTo);
        }

        return $query->orderBy('recorded_at', 'desc')
            ->paginate($perPage);
    }

    public function existsForMemberMonthYear(int $memberId, int $month, int $year): bool
    {
        return Payment::where('member_id', $memberId)
            ->where('payment_month', $month)
            ->where('payment_year', $year)
            ->exists();
    }
}
