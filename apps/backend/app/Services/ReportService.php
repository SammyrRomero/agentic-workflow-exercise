<?php

namespace App\Services;

use App\Models\Benefit;
use App\Models\BenefitType;
use App\Models\Member;
use App\Models\Payment;
use App\Models\Setting;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ReportService
{
    private const ALLOWED_SORT_ORDERS = ['asc', 'desc'];

    private const PER_PAGE_MAX = 100;

    private const PER_PAGE_DEFAULT = 25;

    private array $sortMap = [];

    public function getAssociationName(): string
    {
        return Setting::where('key', 'association_name')->value('value') ?? 'Senior Citizens Association';
    }

    public function memberList(?string $status = null, ?string $name = null, ?string $dateFrom = null, ?string $dateTo = null, string $sortBy = 'last_name', string $sortOrder = 'asc', int $perPage = self::PER_PAGE_DEFAULT, int $page = 1): array
    {
        $this->sortMap = ['name' => 'last_name', 'psca_number' => 'psca_number', 'date_registered' => 'date_registered'];
        $sortBy = $this->validateSortBy($sortBy, 'last_name');
        $sortOrder = $this->validateSortOrder($sortOrder);

        $query = Member::withoutTrashed()->select([
            'id', 'psca_number', 'first_name', 'middle_name', 'last_name',
            'birthdate', 'gender', 'contact_number', 'address', 'status', 'date_registered',
            'philsys_number', 'rrn',
        ]);

        if ($status) {
            $statusLower = strtolower($status);
            if (in_array($statusLower, ['active', 'inactive', 'deceased'])) {
                $query->where('status', $statusLower);
            }
        }

        if ($name) {
            $query->where(function ($q) use ($name) {
                $q->where('first_name', 'like', "%{$name}%")
                    ->orWhere('last_name', 'like', "%{$name}%")
                    ->orWhere('psca_number', 'like', "%{$name}%");
            });
        }

        if ($dateFrom) {
            $query->where('date_registered', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->where('date_registered', '<=', $dateTo);
        }

        $total = $query->count();

        $members = $query->orderBy($sortBy, $sortOrder)
            ->paginate(min($perPage, self::PER_PAGE_MAX), ['*'], 'page', $page);

        $memberCount = $query->count();

        $memberData = collect($members->items())->map(fn (Member $m) => [
            'id' => $m->id,
            'full_name' => trim("{$m->first_name} {$m->middle_name} {$m->last_name}"),
            'psca_number' => $m->psca_number,
            'philsys_number' => $m->philsys_number,
            'rrn' => $m->rrn,
            'status' => $m->status,
            'birthdate' => $m->birthdate?->format('Y-m-d'),
            'contact_number' => $m->contact_number,
            'address' => $m->address,
            'gender' => $m->gender,
            'age' => $m->age,
        ]);

        return [
            'association_name' => $this->getAssociationName(),
            'report_title' => $status
                ? ucfirst($status).' Members'
                : 'Complete Member List',
            'generated_at' => now()->toDateTimeString(),
            'total_members' => $total,
            ...($status ? ["total_{$status}_members" => $total] : []),
            'members' => $memberData,
            'pagination' => $this->buildPagination($members),
        ];
    }

    public function birthdaysByMonth(int $month, ?int $year = null, string $sortBy = 'name', string $sortOrder = 'asc', int $perPage = self::PER_PAGE_DEFAULT, int $page = 1): array
    {
        $this->sortMap = ['name' => 'last_name', 'psca_number' => 'psca_number', 'birthdate' => 'birthdate'];
        $sortBy = $this->validateSortBy($sortBy, 'last_name');
        $sortOrder = $this->validateSortOrder($sortOrder);
        $year = $year ?? now()->year;

        $query = Member::withoutTrashed()
            ->select(['id', 'psca_number', 'first_name', 'middle_name', 'last_name', 'birthdate', 'contact_number'])
            ->whereMonth('birthdate', $month);

        $total = $query->count();

        $members = $query->orderBy($sortBy, $sortOrder)
            ->paginate(min($perPage, self::PER_PAGE_MAX), ['*'], 'page', $page);

        $monthName = now()->month($month)->format('F');

        return [
            'association_name' => $this->getAssociationName(),
            'report_title' => "Members with Birthdays - {$monthName} {$year}",
            'generated_at' => now()->toDateTimeString(),
            'selected_month' => $month,
            'selected_year' => $year,
            'total_members' => $total,
            'members' => collect($members->items())->map(fn (Member $m) => [
                'id' => $m->id,
                'full_name' => trim("{$m->first_name} {$m->middle_name} {$m->last_name}"),
                'psca_number' => $m->psca_number,
                'birthdate' => $m->birthdate?->format('Y-m-d'),
                'contact_number' => $m->contact_number,
            ]),
            'pagination' => $this->buildPagination($members),
        ];
    }

    public function monthlyCollection(int $month, int $year, ?int $memberId = null, string $sortBy = 'payment_date', string $sortOrder = 'asc', int $perPage = self::PER_PAGE_DEFAULT, int $page = 1): array
    {
        $this->sortMap = [
            'payment_date' => 'payments.recorded_at',
            'member_name' => 'members.last_name',
            'psca_number' => 'members.psca_number',
            'amount' => 'payments.amount',
        ];
        $sortBy = $this->validateSortBy($sortBy, 'payments.recorded_at');
        $sortOrder = $this->validateSortOrder($sortOrder);

        $query = Payment::with('member')
            ->where('payment_month', $month)
            ->where('payment_year', $year)
            ->whereHas('member', fn ($q) => $q->withoutTrashed());

        if ($memberId) {
            $query->where('member_id', $memberId);
        }

        $totalCollected = (float) $query->sum('amount');

        $payments = $query->select('payments.*')
            ->join('members', 'payments.member_id', '=', 'members.id')
            ->orderBy($sortBy, $sortOrder)
            ->paginate(min($perPage, self::PER_PAGE_MAX), ['payments.*'], 'page', $page);

        $monthName = now()->month($month)->format('F');

        return [
            'association_name' => $this->getAssociationName(),
            'report_title' => "Monthly Membership Fee Collection - {$monthName} {$year}",
            'generated_at' => now()->toDateTimeString(),
            'selected_month' => $month,
            'selected_year' => $year,
            'total_collected' => $totalCollected,
            'payments' => collect($payments->items())->map(fn (Payment $p) => [
                'id' => $p->id,
                'member_id' => $p->member_id,
                'member_name' => $p->member ? trim("{$p->member->first_name} {$p->member->last_name}") : 'N/A',
                'psca_number' => $p->member?->psca_number ?? 'N/A',
                'payment_month' => $p->payment_month,
                'payment_year' => $p->payment_year,
                'amount' => (float) $p->amount,
                'receipt_number' => $p->receipt_number,
                'recorded_at' => $p->recorded_at?->toDateTimeString(),
            ]),
            'pagination' => $this->buildPagination($payments),
        ];
    }

    public function paymentHistory(int $memberId, string $sortBy = 'payment_date', string $sortOrder = 'desc', int $perPage = self::PER_PAGE_DEFAULT, int $page = 1): array
    {
        $this->sortMap = [
            'payment_date' => 'payments.recorded_at',
            'payment_month' => 'payments.payment_month',
            'payment_year' => 'payments.payment_year',
            'amount' => 'payments.amount',
        ];
        $sortBy = $this->validateSortBy($sortBy, 'payments.recorded_at');
        $sortOrder = $this->validateSortOrder($sortOrder);

        $member = Member::withoutTrashed()->findOrFail($memberId);

        $query = Payment::where('member_id', $memberId);

        $totalPaid = (float) $query->sum('amount');

        $payments = $query->select('payments.*')
            ->orderBy($sortBy, $sortOrder)
            ->paginate(min($perPage, self::PER_PAGE_MAX), ['*'], 'page', $page);

        return [
            'association_name' => $this->getAssociationName(),
            'report_title' => 'Payment History',
            'generated_at' => now()->toDateTimeString(),
            'member_name' => trim("{$member->first_name} {$member->last_name}"),
            'psca_number' => $member->psca_number,
            'total_paid' => $totalPaid,
            'payments' => collect($payments->items())->map(fn (Payment $p) => [
                'id' => $p->id,
                'payment_month' => $p->payment_month,
                'payment_year' => $p->payment_year,
                'amount' => (float) $p->amount,
                'receipt_number' => $p->receipt_number,
                'recorded_at' => $p->recorded_at?->toDateTimeString(),
            ]),
            'pagination' => $this->buildPagination($payments),
        ];
    }

    public function unpaidFees(int $month, int $year, string $sortBy = 'name', string $sortOrder = 'asc', int $perPage = self::PER_PAGE_DEFAULT, int $page = 1): array
    {
        $this->sortMap = ['name' => 'last_name', 'psca_number' => 'psca_number'];
        $sortBy = $this->validateSortBy($sortBy, 'last_name');
        $sortOrder = $this->validateSortOrder($sortOrder);

        $query = Member::withoutTrashed()
            ->whereDoesntHave('payments', function ($q) use ($month, $year) {
                $q->where('payment_month', $month)
                    ->where('payment_year', $year);
            })
            ->select(['id', 'psca_number', 'first_name', 'last_name', 'contact_number']);

        $total = $query->count();

        $members = $query->orderBy($sortBy, $sortOrder)
            ->paginate(min($perPage, self::PER_PAGE_MAX), ['*'], 'page', $page);

        $monthName = now()->month($month)->format('F');

        return [
            'association_name' => $this->getAssociationName(),
            'report_title' => "Unpaid Membership Fees - {$monthName} {$year}",
            'generated_at' => now()->toDateTimeString(),
            'selected_month' => $month,
            'selected_year' => $year,
            'total_unpaid' => $total,
            'members' => collect($members->items())->map(fn (Member $m) => [
                'id' => $m->id,
                'full_name' => trim("{$m->first_name} {$m->last_name}"),
                'psca_number' => $m->psca_number,
                'contact_number' => $m->contact_number,
            ]),
            'pagination' => $this->buildPagination($members),
        ];
    }

    public function collectionSummaryByMonth(int $year): array
    {
        $totals = Payment::where('payment_year', $year)
            ->groupBy('payment_month')
            ->select('payment_month', DB::raw('SUM(amount) as total'))
            ->pluck('total', 'payment_month');

        $months = [];
        for ($m = 1; $m <= 12; $m++) {
            $months[] = [
                'month' => $m,
                'month_name' => now()->month($m)->format('F'),
                'total' => (float) ($totals[$m] ?? 0),
            ];
        }

        return [
            'association_name' => $this->getAssociationName(),
            'report_title' => "Collection Summary by Month - {$year}",
            'generated_at' => now()->toDateTimeString(),
            'selected_year' => $year,
            'grand_total' => (float) Payment::where('payment_year', $year)->sum('amount'),
            'months' => $months,
        ];
    }

    public function collectionSummaryByYear(): array
    {
        $years = Payment::groupBy('payment_year')
            ->select('payment_year', DB::raw('SUM(amount) as total'))
            ->orderBy('payment_year')
            ->get()
            ->map(fn ($row) => [
                'year' => $row->payment_year,
                'total' => (float) $row->total,
            ]);

        return [
            'association_name' => $this->getAssociationName(),
            'report_title' => 'Collection Summary by Year',
            'generated_at' => now()->toDateTimeString(),
            'grand_total' => (float) Payment::sum('amount'),
            'years' => $years,
        ];
    }

    public function benefitsReleased(?int $memberId = null, ?int $benefitTypeId = null, ?string $status = null, ?string $dateFrom = null, ?string $dateTo = null, string $sortBy = 'release_date', string $sortOrder = 'desc', int $perPage = self::PER_PAGE_DEFAULT, int $page = 1): array
    {
        $this->sortMap = [
            'release_date' => 'benefits.release_date',
            'member_name' => 'members.last_name',
            'psca_number' => 'members.psca_number',
            'benefit_type' => 'benefit_types.name',
            'amount' => 'benefits.benefit_value',
        ];
        $sortBy = $this->validateSortBy($sortBy, 'benefits.release_date');
        $sortOrder = $this->validateSortOrder($sortOrder);

        $query = Benefit::with(['member', 'benefitType'])
            ->whereHas('member', fn ($q) => $q->withoutTrashed());

        if ($memberId) {
            $query->where('member_id', $memberId);
        }

        if ($benefitTypeId) {
            $query->where('benefit_type_id', $benefitTypeId);
        }

        if ($dateFrom) {
            $query->where('release_date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->where('release_date', '<=', $dateTo);
        }

        $totalReleased = (float) $query->sum('benefit_value');

        $benefits = $query->select('benefits.*')
            ->join('members', 'benefits.member_id', '=', 'members.id')
            ->leftJoin('benefit_types', 'benefits.benefit_type_id', '=', 'benefit_types.id')
            ->orderBy($sortBy, $sortOrder)
            ->paginate(min($perPage, self::PER_PAGE_MAX), ['benefits.*'], 'page', $page);

        return [
            'association_name' => $this->getAssociationName(),
            'report_title' => 'Benefits Released',
            'generated_at' => now()->toDateTimeString(),
            'total_benefits_released' => $totalReleased,
            'benefits' => collect($benefits->items())->map(fn (Benefit $b) => [
                'id' => $b->id,
                'member_id' => $b->member_id,
                'member_name' => $b->member ? trim("{$b->member->first_name} {$b->member->last_name}") : 'N/A',
                'psca_number' => $b->member?->psca_number ?? 'N/A',
                'benefit_type_id' => $b->benefit_type_id,
                'benefit_type' => $b->benefitType?->name ?? 'N/A',
                'amount' => $b->benefit_value !== null ? (float) $b->benefit_value : null,
                'release_date' => $b->release_date?->format('Y-m-d'),
                'remarks' => $b->remarks,
            ]),
            'pagination' => $this->buildPagination($benefits),
        ];
    }

    public function benefitHistory(int $memberId, string $sortBy = 'release_date', string $sortOrder = 'desc', int $perPage = self::PER_PAGE_DEFAULT, int $page = 1): array
    {
        $this->sortMap = [
            'release_date' => 'benefits.release_date',
            'benefit_type' => 'benefit_types.name',
            'amount' => 'benefits.benefit_value',
        ];
        $sortBy = $this->validateSortBy($sortBy, 'benefits.release_date');
        $sortOrder = $this->validateSortOrder($sortOrder);

        $member = Member::withoutTrashed()->findOrFail($memberId);

        $query = Benefit::with('benefitType')->where('member_id', $memberId);

        $totalBenefits = (float) $query->sum('benefit_value');

        $benefits = $query->select('benefits.*')
            ->leftJoin('benefit_types', 'benefits.benefit_type_id', '=', 'benefit_types.id')
            ->orderBy($sortBy, $sortOrder)
            ->paginate(min($perPage, self::PER_PAGE_MAX), ['benefits.*'], 'page', $page);

        return [
            'association_name' => $this->getAssociationName(),
            'report_title' => 'Benefits History',
            'generated_at' => now()->toDateTimeString(),
            'member_name' => trim("{$member->first_name} {$member->last_name}"),
            'psca_number' => $member->psca_number,
            'total_benefits_received' => $totalBenefits,
            'benefits' => collect($benefits->items())->map(fn (Benefit $b) => [
                'id' => $b->id,
                'benefit_type' => $b->benefitType?->name ?? 'N/A',
                'amount' => $b->benefit_value !== null ? (float) $b->benefit_value : null,
                'release_date' => $b->release_date?->format('Y-m-d'),
                'remarks' => $b->remarks,
            ]),
            'pagination' => $this->buildPagination($benefits),
        ];
    }

    public function benefitsSummaryByType(): array
    {
        $types = BenefitType::withCount('benefits')
            ->withSum('benefits', 'benefit_value')
            ->orderBy('name')
            ->get()
            ->map(fn (BenefitType $t) => [
                'benefit_type_id' => $t->id,
                'benefit_type' => $t->name,
                'count' => $t->benefits_count,
                'total' => (float) ($t->benefits_sum_benefit_value ?? 0),
            ]);

        return [
            'association_name' => $this->getAssociationName(),
            'report_title' => 'Benefits Summary by Benefit Type',
            'generated_at' => now()->toDateTimeString(),
            'grand_total_amount' => (float) Benefit::sum('benefit_value'),
            'grand_total_count' => Benefit::count(),
            'types' => $types,
        ];
    }

    public function benefitsByDateRange(string $dateFrom, string $dateTo, string $sortBy = 'release_date', string $sortOrder = 'desc', int $perPage = self::PER_PAGE_DEFAULT, int $page = 1): array
    {
        $this->sortMap = [
            'release_date' => 'benefits.release_date',
            'member_name' => 'members.last_name',
            'psca_number' => 'members.psca_number',
            'benefit_type' => 'benefit_types.name',
            'amount' => 'benefits.benefit_value',
        ];
        $sortBy = $this->validateSortBy($sortBy, 'benefits.release_date');
        $sortOrder = $this->validateSortOrder($sortOrder);

        $query = Benefit::with(['member', 'benefitType'])
            ->where('release_date', '>=', $dateFrom)
            ->where('release_date', '<=', $dateTo)
            ->whereHas('member', fn ($q) => $q->withoutTrashed());

        $totalReleased = (float) $query->sum('benefit_value');

        $benefits = $query->select('benefits.*')
            ->join('members', 'benefits.member_id', '=', 'members.id')
            ->leftJoin('benefit_types', 'benefits.benefit_type_id', '=', 'benefit_types.id')
            ->orderBy($sortBy, $sortOrder)
            ->paginate(min($perPage, self::PER_PAGE_MAX), ['benefits.*'], 'page', $page);

        return [
            'association_name' => $this->getAssociationName(),
            'report_title' => "Benefits Released ({$dateFrom} to {$dateTo})",
            'generated_at' => now()->toDateTimeString(),
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'total_benefits_released' => $totalReleased,
            'benefits' => collect($benefits->items())->map(fn (Benefit $b) => [
                'id' => $b->id,
                'member_id' => $b->member_id,
                'member_name' => $b->member ? trim("{$b->member->first_name} {$b->member->last_name}") : 'N/A',
                'psca_number' => $b->member?->psca_number ?? 'N/A',
                'benefit_type' => $b->benefitType?->name ?? 'N/A',
                'amount' => $b->benefit_value !== null ? (float) $b->benefit_value : null,
                'release_date' => $b->release_date?->format('Y-m-d'),
            ]),
            'pagination' => $this->buildPagination($benefits),
        ];
    }

    public function getMemberListData(bool $exportAll = false, ?string $status = null, ?string $name = null, ?string $dateFrom = null, ?string $dateTo = null, string $sortBy = 'last_name', string $sortOrder = 'asc'): Collection
    {
        $this->sortMap = ['name' => 'last_name', 'psca_number' => 'psca_number', 'date_registered' => 'date_registered'];
        $sortBy = $this->validateSortBy($sortBy, 'last_name');
        $sortOrder = $this->validateSortOrder($sortOrder);

        $query = Member::withoutTrashed()
            ->select(['id', 'psca_number', 'first_name', 'middle_name', 'last_name', 'birthdate', 'gender', 'contact_number', 'address', 'status', 'date_registered', 'philsys_number', 'rrn']);

        if ($status) {
            $statusLower = strtolower($status);
            if (in_array($statusLower, ['active', 'inactive', 'deceased'])) {
                $query->where('status', $statusLower);
            }
        }

        if ($name) {
            $query->where(function ($q) use ($name) {
                $q->where('first_name', 'like', "%{$name}%")
                    ->orWhere('last_name', 'like', "%{$name}%")
                    ->orWhere('psca_number', 'like', "%{$name}%");
            });
        }

        if ($dateFrom) {
            $query->where('date_registered', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->where('date_registered', '<=', $dateTo);
        }

        return $query->orderBy($sortBy, $sortOrder)->get()
            ->map(fn (Member $m) => [
                'full_name' => trim("{$m->first_name} {$m->middle_name} {$m->last_name}"),
                'psca_number' => $m->psca_number,
                'philsys_number' => $m->philsys_number,
                'rrn' => $m->rrn,
                'status' => $m->status,
                'birthdate' => $m->birthdate?->format('Y-m-d'),
                'contact_number' => $m->contact_number,
                'address' => $m->address,
                'gender' => $m->gender,
                'age' => $m->age,
            ]);
    }

    public function getBirthdayData(int $month, ?int $year = null, string $sortBy = 'last_name', string $sortOrder = 'asc'): Collection
    {
        $this->sortMap = ['name' => 'last_name', 'psca_number' => 'psca_number', 'birthdate' => 'birthdate'];
        $sortBy = $this->validateSortBy($sortBy, 'last_name');
        $sortOrder = $this->validateSortOrder($sortOrder);
        $year = $year ?? now()->year;

        return Member::withoutTrashed()
            ->select(['id', 'psca_number', 'first_name', 'middle_name', 'last_name', 'birthdate', 'contact_number'])
            ->whereMonth('birthdate', $month)
            ->orderBy($sortBy, $sortOrder)
            ->get()
            ->map(fn (Member $m) => [
                'full_name' => trim("{$m->first_name} {$m->middle_name} {$m->last_name}"),
                'psca_number' => $m->psca_number,
                'birthdate' => $m->birthdate?->format('Y-m-d'),
                'contact_number' => $m->contact_number,
            ]);
    }

    public function getPaymentData(int $month, int $year, ?int $memberId = null, string $sortBy = 'payments.recorded_at', string $sortOrder = 'asc'): Collection
    {
        $this->sortMap = ['payment_date' => 'payments.recorded_at', 'member_name' => 'members.last_name', 'psca_number' => 'members.psca_number', 'amount' => 'payments.amount'];
        $sortBy = $this->validateSortBy($sortBy, 'payments.recorded_at');
        $sortOrder = $this->validateSortOrder($sortOrder);

        $query = Payment::with('member')
            ->where('payment_month', $month)
            ->where('payment_year', $year)
            ->whereHas('member', fn ($q) => $q->withoutTrashed());

        if ($memberId) {
            $query->where('member_id', $memberId);
        }

        return $query->select('payments.*')
            ->join('members', 'payments.member_id', '=', 'members.id')
            ->orderBy($sortBy, $sortOrder)
            ->get()
            ->map(fn (Payment $p) => [
                'member_name' => $p->member ? trim("{$p->member->first_name} {$p->member->last_name}") : 'N/A',
                'psca_number' => $p->member?->psca_number ?? 'N/A',
                'payment_month' => $p->payment_month,
                'payment_year' => $p->payment_year,
                'amount' => (float) $p->amount,
                'receipt_number' => $p->receipt_number,
                'recorded_at' => $p->recorded_at?->toDateTimeString(),
            ]);
    }

    public function getBenefitData(?int $memberId = null, ?int $benefitTypeId = null, ?string $dateFrom = null, ?string $dateTo = null, string $sortBy = 'benefits.release_date', string $sortOrder = 'desc'): Collection
    {
        $this->sortMap = ['release_date' => 'benefits.release_date', 'member_name' => 'members.last_name', 'psca_number' => 'members.psca_number', 'benefit_type' => 'benefit_types.name', 'amount' => 'benefits.benefit_value'];
        $sortBy = $this->validateSortBy($sortBy, 'benefits.release_date');
        $sortOrder = $this->validateSortOrder($sortOrder);

        $query = Benefit::with(['member', 'benefitType'])
            ->whereHas('member', fn ($q) => $q->withoutTrashed());

        if ($memberId) {
            $query->where('member_id', $memberId);
        }

        if ($benefitTypeId) {
            $query->where('benefit_type_id', $benefitTypeId);
        }

        if ($dateFrom) {
            $query->where('release_date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->where('release_date', '<=', $dateTo);
        }

        return $query->select('benefits.*')
            ->join('members', 'benefits.member_id', '=', 'members.id')
            ->leftJoin('benefit_types', 'benefits.benefit_type_id', '=', 'benefit_types.id')
            ->orderBy($sortBy, $sortOrder)
            ->get()
            ->map(fn (Benefit $b) => [
                'member_name' => $b->member ? trim("{$b->member->first_name} {$b->member->last_name}") : 'N/A',
                'psca_number' => $b->member?->psca_number ?? 'N/A',
                'benefit_type' => $b->benefitType?->name ?? 'N/A',
                'amount' => $b->benefit_value !== null ? (float) $b->benefit_value : null,
                'release_date' => $b->release_date?->format('Y-m-d'),
                'remarks' => $b->remarks,
            ]);
    }

    private function validateSortBy(string $sortBy, string $default): string
    {
        if (isset($this->sortMap[$sortBy])) {
            return $this->sortMap[$sortBy];
        }

        return $default;
    }

    private function validateSortOrder(string $sortOrder): string
    {
        return in_array(strtolower($sortOrder), self::ALLOWED_SORT_ORDERS)
            ? strtolower($sortOrder)
            : 'asc';
    }

    private function buildPagination(LengthAwarePaginator $paginator): array
    {
        return [
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),
            'from' => $paginator->firstItem(),
            'to' => $paginator->lastItem(),
        ];
    }
}
