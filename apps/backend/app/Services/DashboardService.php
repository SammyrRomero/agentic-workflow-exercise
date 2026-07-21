<?php

namespace App\Services;

use App\Models\Benefit;
use App\Models\Member;
use App\Models\Payment;
use App\Models\Setting;
use Illuminate\Support\Collection;

class DashboardService
{
    public function getDashboardData(): array
    {
        $associationName = Setting::where('key', 'association_name')->value('value')
            ?? 'Senior Citizens Association Management System';

        return [
            'association_name' => $associationName,
            'stats' => $this->getMemberStats() + $this->getPaymentStats() + $this->getBenefitStats(),
            'recent_payments' => [
                'items' => $this->getRecentPayments(),
                'total' => $this->getRecentPaymentsTotal(),
            ],
            'recent_benefits' => [
                'items' => $this->getRecentBenefits(),
                'total' => $this->getRecentBenefitsTotal(),
            ],
            'recent_members' => [
                'items' => $this->getRecentMembers(),
                'total' => $this->getRecentMembersTotal(),
            ],
            'birthdays' => $this->getBirthdaysThisMonth(),
            'unpaid_members' => $this->getUnpaidMembers(),
            'fee_chart' => $this->getFeeChartData(),
            'benefit_chart' => $this->getBenefitChartData(),
        ];
    }

    public function getMemberStats(): array
    {
        return [
            'total_members' => Member::withoutTrashed()->count(),
            'active_members' => Member::withoutTrashed()->active()->count(),
            'inactive_members' => Member::withoutTrashed()->inactive()->count(),
            'deceased_members' => Member::withoutTrashed()->deceased()->count(),
        ];
    }

    public function getPaymentStats(): array
    {
        $now = now();

        return [
            'monthly_collections' => (string) Payment::where('payment_month', $now->month)
                ->where('payment_year', $now->year)
                ->sum('amount'),
            'yearly_collections' => (string) Payment::where('payment_year', $now->year)
                ->sum('amount'),
        ];
    }

    public function getBenefitStats(): array
    {
        $now = now();

        return [
            'yearly_benefits' => (string) Benefit::whereYear('release_date', $now->year)
                ->sum('benefit_value'),
        ];
    }

    public function getRecentPayments(): Collection
    {
        return Payment::with('member')
            ->whereHas('member', fn ($q) => $q->withoutTrashed())
            ->orderBy('recorded_at', 'desc')
            ->take(10)
            ->get()
            ->map(fn (Payment $payment) => [
                'id' => $payment->id,
                'member_id' => $payment->member_id,
                'member_name' => $payment->member->first_name.' '.$payment->member->last_name,
                'amount' => (string) $payment->amount,
                'payment_month' => $payment->payment_month,
                'payment_year' => $payment->payment_year,
                'recorded_at' => $payment->recorded_at?->toIso8601String(),
            ]);
    }

    public function getRecentPaymentsTotal(): int
    {
        return Payment::whereHas('member', fn ($q) => $q->withoutTrashed())->count();
    }

    public function getRecentBenefits(): Collection
    {
        return Benefit::with(['member', 'benefitType'])
            ->whereHas('member', fn ($q) => $q->withoutTrashed())
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get()
            ->map(fn (Benefit $benefit) => [
                'id' => $benefit->id,
                'member_id' => $benefit->member_id,
                'member_name' => $benefit->member->first_name.' '.$benefit->member->last_name,
                'benefit_type_name' => $benefit->benefitType?->name ?? '',
                'benefit_value' => $benefit->benefit_value !== null ? (string) $benefit->benefit_value : null,
                'release_date' => $benefit->release_date?->format('Y-m-d'),
                'created_at' => $benefit->created_at?->toIso8601String(),
            ]);
    }

    public function getRecentBenefitsTotal(): int
    {
        return Benefit::whereHas('member', fn ($q) => $q->withoutTrashed())->count();
    }

    public function getRecentMembers(): Collection
    {
        return Member::withoutTrashed()
            ->orderBy('date_registered', 'desc')
            ->take(10)
            ->get()
            ->map(fn (Member $member) => [
                'id' => $member->id,
                'psca_number' => $member->psca_number,
                'first_name' => $member->first_name,
                'last_name' => $member->last_name,
                'status' => $member->status,
                'date_registered' => $member->date_registered?->toIso8601String(),
            ]);
    }

    public function getRecentMembersTotal(): int
    {
        return Member::withoutTrashed()->count();
    }

    public function getBirthdaysThisMonth(): Collection
    {
        return Member::withoutTrashed()
            ->whereMonth('birthdate', now()->month)
            ->orderBy('birthdate')
            ->get(['id', 'first_name', 'last_name', 'birthdate'])
            ->map(fn (Member $member) => [
                'id' => $member->id,
                'first_name' => $member->first_name,
                'last_name' => $member->last_name,
                'birthdate' => $member->birthdate?->format('Y-m-d'),
            ]);
    }

    public function getUnpaidMembers(): Collection
    {
        $now = now();

        return Member::withoutTrashed()
            ->whereDoesntHave('payments', function ($query) use ($now) {
                $query->where('payment_month', $now->month)
                    ->where('payment_year', $now->year);
            })
            ->orderBy('last_name')
            ->get(['id', 'first_name', 'last_name'])
            ->map(fn (Member $member) => [
                'id' => $member->id,
                'first_name' => $member->first_name,
                'last_name' => $member->last_name,
            ]);
    }

    public function getFeeChartData(): array
    {
        $months = $this->getLast12Months();
        $firstMonth = $months[0];

        $payments = Payment::where(function ($query) use ($months) {
            foreach ($months as $m) {
                $query->orWhere(function ($q) use ($m) {
                    $q->where('payment_year', $m['year'])
                        ->where('payment_month', $m['month']);
                });
            }
        })->get(['payment_month', 'payment_year', 'amount']);

        $grouped = $payments->groupBy(fn ($p) => $p->payment_year.'-'.$p->payment_month)
            ->map(fn ($group) => (string) $group->sum('amount'));

        return collect($months)->map(fn ($m) => [
            'month' => $m['month'],
            'year' => $m['year'],
            'total' => $grouped->get($m['year'].'-'.$m['month'], '0'),
        ])->values()->toArray();
    }

    public function getBenefitChartData(): array
    {
        $months = $this->getLast12Months();

        $benefits = Benefit::where(function ($query) use ($months) {
            foreach ($months as $m) {
                $query->orWhere(function ($q) use ($m) {
                    $q->whereYear('release_date', $m['year'])
                        ->whereMonth('release_date', $m['month']);
                });
            }
        })->get(['release_date', 'benefit_value']);

        $grouped = $benefits->groupBy(fn ($b) => $b->release_date->format('Y').'-'.$b->release_date->format('n'))
            ->map(fn ($group) => (string) $group->sum('benefit_value'));

        return collect($months)->map(fn ($m) => [
            'month' => $m['month'],
            'year' => $m['year'],
            'total' => $grouped->get($m['year'].'-'.$m['month'], '0'),
        ])->values()->toArray();
    }

    private function getLast12Months(): array
    {
        $months = [];
        $now = now();

        for ($i = 11; $i >= 0; $i--) {
            $date = $now->copy()->subMonths($i);
            $months[] = [
                'month' => (int) $date->format('n'),
                'year' => (int) $date->format('Y'),
            ];
        }

        return $months;
    }
}
