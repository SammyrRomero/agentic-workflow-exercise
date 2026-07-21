<?php

namespace App\Http\Controllers;

use App\Exports\BenefitsExport;
use App\Exports\BenefitsSummaryExport;
use App\Exports\BirthdaysExport;
use App\Exports\MembersExport;
use App\Exports\PaymentsExport;
use App\Exports\SummaryMonthExport;
use App\Exports\SummaryYearExport;
use App\Models\Member;
use App\Models\Payment;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function __construct(
        private readonly ReportService $reportService,
    ) {}

    public function memberList(Request $request): JsonResponse
    {
        $data = $this->reportService->memberList(
            status: $request->query('status'),
            name: $request->query('name'),
            dateFrom: $request->query('date_from'),
            dateTo: $request->query('date_to'),
            sortBy: $request->query('sort_by', 'last_name'),
            sortOrder: $request->query('sort_order', 'asc'),
            perPage: (int) $request->query('per_page', 25),
            page: (int) $request->query('page', 1),
        );

        return response()->json(['success' => true, 'data' => $data, 'error' => null]);
    }

    public function activeMembers(Request $request): JsonResponse
    {
        $data = $this->reportService->memberList(
            status: 'active',
            name: $request->query('name'),
            dateFrom: $request->query('date_from'),
            dateTo: $request->query('date_to'),
            sortBy: $request->query('sort_by', 'last_name'),
            sortOrder: $request->query('sort_order', 'asc'),
            perPage: (int) $request->query('per_page', 25),
            page: (int) $request->query('page', 1),
        );

        return response()->json(['success' => true, 'data' => $data, 'error' => null]);
    }

    public function inactiveMembers(Request $request): JsonResponse
    {
        $data = $this->reportService->memberList(
            status: 'inactive',
            name: $request->query('name'),
            dateFrom: $request->query('date_from'),
            dateTo: $request->query('date_to'),
            sortBy: $request->query('sort_by', 'last_name'),
            sortOrder: $request->query('sort_order', 'asc'),
            perPage: (int) $request->query('per_page', 25),
            page: (int) $request->query('page', 1),
        );

        return response()->json(['success' => true, 'data' => $data, 'error' => null]);
    }

    public function deceasedMembers(Request $request): JsonResponse
    {
        $data = $this->reportService->memberList(
            status: 'deceased',
            name: $request->query('name'),
            dateFrom: $request->query('date_from'),
            dateTo: $request->query('date_to'),
            sortBy: $request->query('sort_by', 'last_name'),
            sortOrder: $request->query('sort_order', 'asc'),
            perPage: (int) $request->query('per_page', 25),
            page: (int) $request->query('page', 1),
        );

        return response()->json(['success' => true, 'data' => $data, 'error' => null]);
    }

    public function birthdaysByMonth(Request $request): JsonResponse
    {
        $request->validate([
            'month' => 'required|numeric|between:1,12',
            'year' => 'nullable|numeric|min:1900|max:2099',
        ]);

        $data = $this->reportService->birthdaysByMonth(
            month: (int) $request->query('month'),
            year: $request->has('year') ? (int) $request->query('year') : null,
            sortBy: $request->query('sort_by', 'name'),
            sortOrder: $request->query('sort_order', 'asc'),
            perPage: (int) $request->query('per_page', 25),
            page: (int) $request->query('page', 1),
        );

        return response()->json(['success' => true, 'data' => $data, 'error' => null]);
    }

    public function exportBirthdaysPDF(Request $request)
    {
        $request->validate([
            'month' => 'required|numeric|between:1,12',
            'year' => 'nullable|numeric|min:1900|max:2099',
        ]);

        $data = $this->reportService->getBirthdayData(
            month: (int) $request->query('month'),
            year: $request->has('year') ? (int) $request->query('year') : null,
            sortBy: $request->query('sort_by', 'name'),
            sortOrder: $request->query('sort_order', 'asc'),
        );

        $monthName = now()->month((int) $request->query('month'))->format('F');
        $year = $request->query('year', now()->year);

        $pdf = Pdf::loadView('reports.members.birthdays', [
            'associationName' => $this->reportService->getAssociationName(),
            'title' => "Members with Birthdays - {$monthName} {$year}",
            'generatedAt' => now()->toDateTimeString(),
            'members' => $data,
        ]);

        return $pdf->download("Birthdays_{$monthName}_{$year}-".now()->format('Y-m-d').'.pdf');
    }

    public function exportBirthdaysExcel(Request $request)
    {
        $request->validate([
            'month' => 'required|numeric|between:1,12',
            'year' => 'nullable|numeric|min:1900|max:2099',
        ]);

        $data = $this->reportService->getBirthdayData(
            month: (int) $request->query('month'),
            year: $request->has('year') ? (int) $request->query('year') : null,
            sortBy: $request->query('sort_by', 'name'),
            sortOrder: $request->query('sort_order', 'asc'),
        );

        $monthName = now()->month((int) $request->query('month'))->format('F');
        $year = $request->query('year', now()->year);

        return Excel::download(new BirthdaysExport($data), "Birthdays_{$monthName}_{$year}-".now()->format('Y-m-d').'.xlsx');
    }

    public function monthlyCollection(Request $request): JsonResponse
    {
        $request->validate([
            'month' => 'required|numeric|between:1,12',
            'year' => 'required|numeric|min:1900|max:2099',
            'member_id' => 'nullable|numeric|exists:members,id',
        ]);

        $data = $this->reportService->monthlyCollection(
            month: (int) $request->query('month'),
            year: (int) $request->query('year'),
            memberId: $request->has('member_id') ? (int) $request->query('member_id') : null,
            sortBy: $request->query('sort_by', 'payment_date'),
            sortOrder: $request->query('sort_order', 'asc'),
            perPage: (int) $request->query('per_page', 25),
            page: (int) $request->query('page', 1),
        );

        return response()->json(['success' => true, 'data' => $data, 'error' => null]);
    }

    public function paymentHistory(Request $request, int $member): JsonResponse
    {
        $data = $this->reportService->paymentHistory(
            memberId: $member,
            sortBy: $request->query('sort_by', 'payment_date'),
            sortOrder: $request->query('sort_order', 'desc'),
            perPage: (int) $request->query('per_page', 25),
            page: (int) $request->query('page', 1),
        );

        return response()->json(['success' => true, 'data' => $data, 'error' => null]);
    }

    public function unpaidFees(Request $request): JsonResponse
    {
        $request->validate([
            'month' => 'required|numeric|between:1,12',
            'year' => 'required|numeric|min:1900|max:2099',
        ]);

        $data = $this->reportService->unpaidFees(
            month: (int) $request->query('month'),
            year: (int) $request->query('year'),
            sortBy: $request->query('sort_by', 'name'),
            sortOrder: $request->query('sort_order', 'asc'),
            perPage: (int) $request->query('per_page', 25),
            page: (int) $request->query('page', 1),
        );

        return response()->json(['success' => true, 'data' => $data, 'error' => null]);
    }

    public function collectionSummaryByMonth(Request $request): JsonResponse
    {
        $request->validate([
            'year' => 'required|numeric|min:1900|max:2099',
        ]);

        $data = $this->reportService->collectionSummaryByMonth(
            year: (int) $request->query('year'),
        );

        return response()->json(['success' => true, 'data' => $data, 'error' => null]);
    }

    public function collectionSummaryByYear(): JsonResponse
    {
        $data = $this->reportService->collectionSummaryByYear();

        return response()->json(['success' => true, 'data' => $data, 'error' => null]);
    }

    public function benefitsReleased(Request $request): JsonResponse
    {
        $data = $this->reportService->benefitsReleased(
            memberId: $request->has('member_id') ? (int) $request->query('member_id') : null,
            benefitTypeId: $request->has('benefit_type_id') ? (int) $request->query('benefit_type_id') : null,
            status: $request->query('status'),
            dateFrom: $request->query('date_from'),
            dateTo: $request->query('date_to'),
            sortBy: $request->query('sort_by', 'release_date'),
            sortOrder: $request->query('sort_order', 'desc'),
            perPage: (int) $request->query('per_page', 25),
            page: (int) $request->query('page', 1),
        );

        return response()->json(['success' => true, 'data' => $data, 'error' => null]);
    }

    public function benefitHistory(Request $request, int $member): JsonResponse
    {
        $data = $this->reportService->benefitHistory(
            memberId: $member,
            sortBy: $request->query('sort_by', 'release_date'),
            sortOrder: $request->query('sort_order', 'desc'),
            perPage: (int) $request->query('per_page', 25),
            page: (int) $request->query('page', 1),
        );

        return response()->json(['success' => true, 'data' => $data, 'error' => null]);
    }

    public function benefitsSummaryByType(): JsonResponse
    {
        $data = $this->reportService->benefitsSummaryByType();

        return response()->json(['success' => true, 'data' => $data, 'error' => null]);
    }

    public function benefitsByDateRange(Request $request): JsonResponse
    {
        $request->validate([
            'date_from' => 'required|date',
            'date_to' => 'required|date|after_or_equal:date_from',
        ]);

        $data = $this->reportService->benefitsByDateRange(
            dateFrom: $request->query('date_from'),
            dateTo: $request->query('date_to'),
            sortBy: $request->query('sort_by', 'release_date'),
            sortOrder: $request->query('sort_order', 'desc'),
            perPage: (int) $request->query('per_page', 25),
            page: (int) $request->query('page', 1),
        );

        return response()->json(['success' => true, 'data' => $data, 'error' => null]);
    }

    public function exportMemberListPDF(Request $request)
    {
        $data = $this->reportService->getMemberListData(
            status: $request->query('status'),
            name: $request->query('name'),
            dateFrom: $request->query('date_from'),
            dateTo: $request->query('date_to'),
            sortBy: $request->query('sort_by', 'last_name'),
            sortOrder: $request->query('sort_order', 'asc'),
        );

        $title = $request->query('status')
            ? ucfirst($request->query('status')).' Members'
            : 'Complete Member List';

        $pdf = Pdf::loadView('reports.members.member-list', [
            'associationName' => $this->reportService->getAssociationName(),
            'title' => $title,
            'generatedAt' => now()->toDateTimeString(),
            'members' => $data,
        ]);

        return $pdf->download("{$title}-".now()->format('Y-m-d').'.pdf');
    }

    public function exportMemberListExcel(Request $request)
    {
        $data = $this->reportService->getMemberListData(
            status: $request->query('status'),
            name: $request->query('name'),
            dateFrom: $request->query('date_from'),
            dateTo: $request->query('date_to'),
            sortBy: $request->query('sort_by', 'last_name'),
            sortOrder: $request->query('sort_order', 'asc'),
        );

        $title = $request->query('status')
            ? ucfirst($request->query('status')).'_Members'
            : 'Complete_Member_List';

        return Excel::download(new MembersExport($data), "{$title}-".now()->format('Y-m-d').'.xlsx');
    }

    public function exportMonthlyCollectionPDF(Request $request)
    {
        $request->validate([
            'month' => 'required|numeric|between:1,12',
            'year' => 'required|numeric|min:1900|max:2099',
        ]);

        $data = $this->reportService->monthlyCollection(
            month: (int) $request->query('month'),
            year: (int) $request->query('year'),
            memberId: $request->has('member_id') ? (int) $request->query('member_id') : null,
            sortBy: $request->query('sort_by', 'payment_date'),
            sortOrder: $request->query('sort_order', 'asc'),
            perPage: 100000,
            page: 1,
        );

        $monthName = now()->month((int) $request->query('month'))->format('F');
        $title = "Monthly_Collection_{$monthName}_{$request->query('year')}";

        $pdf = Pdf::loadView('reports.payments.monthly-collection', [
            'associationName' => $this->reportService->getAssociationName(),
            'title' => "Monthly Membership Fee Collection - {$monthName} {$request->query('year')}",
            'generatedAt' => now()->toDateTimeString(),
            'payments' => collect($data['payments']),
            'totalCollected' => $data['total_collected'],
        ]);

        return $pdf->download("{$title}-".now()->format('Y-m-d').'.pdf');
    }

    public function exportMonthlyCollectionExcel(Request $request)
    {
        $request->validate([
            'month' => 'required|numeric|between:1,12',
            'year' => 'required|numeric|min:1900|max:2099',
        ]);

        $data = $this->reportService->getPaymentData(
            month: (int) $request->query('month'),
            year: (int) $request->query('year'),
            memberId: $request->has('member_id') ? (int) $request->query('member_id') : null,
            sortBy: $request->query('sort_by', 'payments.recorded_at'),
            sortOrder: $request->query('sort_order', 'asc'),
        );

        $monthName = now()->month((int) $request->query('month'))->format('F');
        $title = "Monthly_Collection_{$monthName}_{$request->query('year')}";

        return Excel::download(new PaymentsExport($data), "{$title}-".now()->format('Y-m-d').'.xlsx');
    }

    public function exportBenefitsReleasedPDF(Request $request)
    {
        $data = $this->reportService->getBenefitData(
            memberId: $request->has('member_id') ? (int) $request->query('member_id') : null,
            benefitTypeId: $request->has('benefit_type_id') ? (int) $request->query('benefit_type_id') : null,
            dateFrom: $request->query('date_from'),
            dateTo: $request->query('date_to'),
            sortBy: $request->query('sort_by', 'benefits.release_date'),
            sortOrder: $request->query('sort_order', 'desc'),
        );

        $pdf = Pdf::loadView('reports.benefits.benefits-released', [
            'associationName' => $this->reportService->getAssociationName(),
            'title' => 'Benefits Released',
            'generatedAt' => now()->toDateTimeString(),
            'benefits' => $data,
        ]);

        return $pdf->download('Benefits_Released-'.now()->format('Y-m-d').'.pdf');
    }

    public function exportBenefitsReleasedExcel(Request $request)
    {
        $data = $this->reportService->getBenefitData(
            memberId: $request->has('member_id') ? (int) $request->query('member_id') : null,
            benefitTypeId: $request->has('benefit_type_id') ? (int) $request->query('benefit_type_id') : null,
            dateFrom: $request->query('date_from'),
            dateTo: $request->query('date_to'),
            sortBy: $request->query('sort_by', 'benefits.release_date'),
            sortOrder: $request->query('sort_order', 'desc'),
        );

        return Excel::download(new BenefitsExport($data), 'Benefits_Released-'.now()->format('Y-m-d').'.xlsx');
    }

    public function exportBenefitHistoryPDF(Request $request, int $member)
    {
        $data = $this->reportService->benefitHistory(
            memberId: $member,
            perPage: 1000000,
            page: 1,
        );

        $pdf = Pdf::loadView('reports.benefits.benefit-history', [
            'associationName' => $this->reportService->getAssociationName(),
            'title' => 'Benefits History',
            'generatedAt' => now()->toDateTimeString(),
            'benefits' => collect($data['benefits']),
        ]);

        $filename = 'Benefits_History-'.str_replace(' ', '_', $data['member_name']).'-'.now()->format('Y-m-d').'.pdf';

        return $pdf->download($filename);
    }

    public function exportBenefitHistoryExcel(Request $request, int $member)
    {
        $data = $this->reportService->getBenefitData(
            memberId: $member,
            sortBy: $request->query('sort_by', 'benefits.release_date'),
            sortOrder: $request->query('sort_order', 'desc'),
        );

        return Excel::download(new BenefitsExport($data), 'Benefits_History-'.now()->format('Y-m-d').'.xlsx');
    }

    public function exportBenefitsSummaryByTypePDF(Request $request)
    {
        $data = $this->reportService->benefitsSummaryByType();

        $pdf = Pdf::loadView('reports.benefits.summary-type', [
            'associationName' => $this->reportService->getAssociationName(),
            'title' => 'Benefits Summary by Benefit Type',
            'generatedAt' => now()->toDateTimeString(),
            'types' => collect($data['types']),
            'grandTotalAmount' => $data['grand_total_amount'],
            'grandTotalCount' => $data['grand_total_count'],
        ]);

        return $pdf->download('Benefits_Summary_by_Type-'.now()->format('Y-m-d').'.pdf');
    }

    public function exportBenefitsSummaryByTypeExcel(Request $request)
    {
        $data = $this->reportService->benefitsSummaryByType();

        return Excel::download(new BenefitsSummaryExport(collect($data['types'])), 'Benefits_Summary_by_Type-'.now()->format('Y-m-d').'.xlsx');
    }

    public function exportBenefitsByDateRangePDF(Request $request)
    {
        $request->validate([
            'date_from' => 'required|date',
            'date_to' => 'required|date|after_or_equal:date_from',
        ]);

        $data = $this->reportService->benefitsByDateRange(
            dateFrom: $request->query('date_from'),
            dateTo: $request->query('date_to'),
            perPage: 1000000,
            page: 1,
        );

        $pdf = Pdf::loadView('reports.benefits.date-range', [
            'associationName' => $this->reportService->getAssociationName(),
            'title' => "Benefits Released ({$request->query('date_from')} to {$request->query('date_to')})",
            'generatedAt' => now()->toDateTimeString(),
            'benefits' => collect($data['benefits']),
            'totalBenefitsReleased' => $data['total_benefits_released'],
        ]);

        return $pdf->download('Benefits_Date_Range-'.now()->format('Y-m-d').'.pdf');
    }

    public function exportBenefitsByDateRangeExcel(Request $request)
    {
        $request->validate([
            'date_from' => 'required|date',
            'date_to' => 'required|date|after_or_equal:date_from',
        ]);

        $data = $this->reportService->getBenefitData(
            dateFrom: $request->query('date_from'),
            dateTo: $request->query('date_to'),
        );

        return Excel::download(new BenefitsExport($data), 'Benefits_Date_Range-'.now()->format('Y-m-d').'.xlsx');
    }

    public function exportPaymentHistoryPDF(Request $request, int $member)
    {
        $data = $this->reportService->paymentHistory(
            memberId: $member,
            perPage: 1000000,
            page: 1,
        );

        $pdf = Pdf::loadView('reports.payments.payment-history', [
            'associationName' => $this->reportService->getAssociationName(),
            'title' => 'Payment History',
            'generatedAt' => now()->toDateTimeString(),
            'payments' => collect($data['payments']),
            'memberName' => $data['member_name'],
            'pscaNumber' => $data['psca_number'],
            'totalPaid' => $data['total_paid'],
        ]);

        $filename = 'Payment_History-'.str_replace(' ', '_', $data['member_name']).'-'.now()->format('Y-m-d').'.pdf';

        return $pdf->download($filename);
    }

    public function exportPaymentHistoryExcel(Request $request, int $member)
    {
        $payments = Payment::with('member')
            ->where('member_id', $member)
            ->get()
            ->map(fn ($p) => [
                'member_name' => $p->member ? trim("{$p->member->first_name} {$p->member->last_name}") : 'N/A',
                'psca_number' => $p->member?->psca_number ?? 'N/A',
                'payment_month' => $p->payment_month,
                'payment_year' => $p->payment_year,
                'amount' => (float) $p->amount,
                'receipt_number' => $p->receipt_number,
                'recorded_at' => $p->recorded_at?->toDateTimeString(),
            ]);

        return Excel::download(new PaymentsExport(collect($payments)), 'Payment_History-'.now()->format('Y-m-d').'.xlsx');
    }

    public function exportUnpaidFeesPDF(Request $request)
    {
        $request->validate([
            'month' => 'required|numeric|between:1,12',
            'year' => 'required|numeric|min:1900|max:2099',
        ]);

        $data = $this->reportService->unpaidFees(
            month: (int) $request->query('month'),
            year: (int) $request->query('year'),
            perPage: 1000000,
            page: 1,
        );

        $pdf = Pdf::loadView('reports.payments.unpaid-fees', [
            'associationName' => $this->reportService->getAssociationName(),
            'title' => 'Unpaid Membership Fees',
            'generatedAt' => now()->toDateTimeString(),
            'members' => collect($data['members']),
            'selectedMonth' => $data['selected_month'],
            'selectedYear' => $data['selected_year'],
            'totalUnpaid' => $data['total_unpaid'],
        ]);

        $monthName = now()->month((int) $request->query('month'))->format('F');

        return $pdf->download("Unpaid_Fees_{$monthName}_{$request->query('year')}-".now()->format('Y-m-d').'.pdf');
    }

    public function exportUnpaidFeesExcel(Request $request)
    {
        $request->validate([
            'month' => 'required|numeric|between:1,12',
            'year' => 'required|numeric|min:1900|max:2099',
        ]);

        $members = Member::withoutTrashed()
            ->whereDoesntHave('payments', function ($q) use ($request) {
                $q->where('payment_month', (int) $request->query('month'))
                    ->where('payment_year', (int) $request->query('year'));
            })
            ->select(['id', 'psca_number', 'first_name', 'last_name', 'contact_number'])
            ->get()
            ->map(fn ($m) => [
                'full_name' => trim("{$m->first_name} {$m->last_name}"),
                'psca_number' => $m->psca_number,
                'contact_number' => $m->contact_number,
            ]);

        $monthName = now()->month((int) $request->query('month'))->format('F');

        return Excel::download(new MembersExport(collect($members)), "Unpaid_Fees_{$monthName}_{$request->query('year')}-".now()->format('Y-m-d').'.xlsx');
    }

    public function exportSummaryMonthPDF(Request $request)
    {
        $request->validate([
            'year' => 'required|numeric|min:1900|max:2099',
        ]);

        $data = $this->reportService->collectionSummaryByMonth(
            year: (int) $request->query('year'),
        );

        $pdf = Pdf::loadView('reports.payments.summary-month', [
            'associationName' => $this->reportService->getAssociationName(),
            'title' => "Collection Summary by Month - {$request->query('year')}",
            'generatedAt' => now()->toDateTimeString(),
            'months' => collect($data['months']),
            'grandTotal' => $data['grand_total'],
        ]);

        return $pdf->download("Collection_Summary_by_Month_{$request->query('year')}-".now()->format('Y-m-d').'.pdf');
    }

    public function exportSummaryMonthExcel(Request $request)
    {
        $request->validate([
            'year' => 'required|numeric|min:1900|max:2099',
        ]);

        $data = $this->reportService->collectionSummaryByMonth(
            year: (int) $request->query('year'),
        );

        return Excel::download(new SummaryMonthExport(collect($data['months'])), "Collection_Summary_by_Month_{$request->query('year')}-".now()->format('Y-m-d').'.xlsx');
    }

    public function exportSummaryYearPDF(Request $request)
    {
        $data = $this->reportService->collectionSummaryByYear();

        $pdf = Pdf::loadView('reports.payments.summary-year', [
            'associationName' => $this->reportService->getAssociationName(),
            'title' => 'Collection Summary by Year',
            'generatedAt' => now()->toDateTimeString(),
            'years' => collect($data['years']),
            'grandTotal' => $data['grand_total'],
        ]);

        return $pdf->download('Collection_Summary_by_Year-'.now()->format('Y-m-d').'.pdf');
    }

    public function exportSummaryYearExcel(Request $request)
    {
        $data = $this->reportService->collectionSummaryByYear();

        return Excel::download(new SummaryYearExport(collect($data['years'])), 'Collection_Summary_by_Year-'.now()->format('Y-m-d').'.xlsx');
    }
}
