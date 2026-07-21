<?php

namespace App\Services;

use App\Models\Member;
use App\Models\Payment;
use App\Repositories\PaymentRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function __construct(
        private readonly PaymentRepository $paymentRepository,
    ) {}

    /** @param array<string, mixed> $data */
    public function recordPayment(Member $member, array $data, int $recordedBy): Payment
    {
        return DB::transaction(function () use ($member, $data, $recordedBy) {
            return $this->paymentRepository->create([
                'member_id' => $member->id,
                'payment_month' => $data['payment_month'],
                'payment_year' => $data['payment_year'],
                'receipt_number' => $data['receipt_number'],
                'amount' => $data['amount'],
                'recorded_by' => $recordedBy,
                'recorded_at' => now(),
            ]);
        });
    }

    /** @return array{payments: LengthAwarePaginator<int, Payment>, running_total: string} */
    public function getHistory(int $memberId, int $perPage = 20, ?int $year = null, ?int $month = null): array
    {
        $payments = $this->paymentRepository->getByMember($memberId, $perPage, $year, $month);
        $runningTotal = $this->paymentRepository->getRunningTotal($memberId);

        return [
            'payments' => $payments,
            'running_total' => $runningTotal,
        ];
    }

    /** @return array{outstanding_months: array<int, array{month: int, year: int, month_name: string, amount_due: float}>, years: array<int, int>, fully_paid: bool} */
    public function getOutstandingMonths(Member $member, ?int $filterYear = null): array
    {
        $paidMonths = $this->paymentRepository->getPaidMonths($member->id);

        $paidSet = collect($paidMonths)
            ->map(fn ($p) => "{$p['year']}-{$p['month']}")
            ->values()
            ->toArray();

        $startDate = $member->date_registered
            ? Carbon::parse($member->date_registered)
            : $member->created_at;

        $endDate = now();

        $allOutstanding = [];
        $years = [];
        $current = $startDate->copy()->startOfMonth();

        while ($current->lte($endDate)) {
            $key = "{$current->year}-{$current->month}";
            if (! in_array($key, $paidSet, true)) {
                $allOutstanding[] = [
                    'month' => $current->month,
                    'year' => $current->year,
                    'month_name' => $current->format('F'),
                    'amount_due' => 0.00,
                ];
                $years[$current->year] = $current->year;
            }
            $current->addMonth();
        }

        $years = array_values($years);
        sort($years);

        $outstanding = $filterYear
            ? array_values(array_filter($allOutstanding, fn ($m) => $m['year'] === $filterYear))
            : $allOutstanding;

        return [
            'outstanding_months' => $outstanding,
            'years' => $years,
            'fully_paid' => empty($allOutstanding),
        ];
    }

    /** @return LengthAwarePaginator<int, Payment> */
    public function searchPayments(
        int $perPage = 20,
        ?int $year = null,
        ?int $month = null,
        ?string $memberName = null,
        ?string $memberNumber = null,
        ?string $dateFrom = null,
        ?string $dateTo = null,
    ): LengthAwarePaginator {
        return $this->paymentRepository->search(
            $perPage, $year, $month, $memberName, $memberNumber, $dateFrom, $dateTo
        );
    }
}
