<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\BenefitController;
use App\Http\Controllers\BenefitTypeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SystemInfoController;
use App\Models\Setting;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json([
        'success' => true,
        'data' => [
            'status' => 'healthy',
            'timestamp' => now()->toIso8601String(),
        ],
        'error' => null,
    ]);
});

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/association-info', function () {
    $name = Setting::where('key', 'association_name')->value('value')
        ?? 'Senior Citizens Association';

    return response()->json([
        'success' => true,
        'data' => ['association_name' => $name],
        'error' => null,
    ]);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    Route::get('/tokens', [AuthController::class, 'tokens']);
    Route::delete('/tokens/{id}', [AuthController::class, 'revokeToken']);

    Route::get('/members', [MemberController::class, 'index']);
    Route::post('/members', [MemberController::class, 'store']);
    Route::get('/members/{member}', [MemberController::class, 'show']);
    Route::put('/members/{member}', [MemberController::class, 'update']);
    Route::delete('/members/{member}', [MemberController::class, 'destroy']);
    Route::patch('/members/{member}/restore', [MemberController::class, 'restore']);

    Route::get('/benefit-types', [BenefitTypeController::class, 'index']);
    Route::post('/benefit-types', [BenefitTypeController::class, 'store']);
    Route::get('/benefit-types/{benefit_type}', [BenefitTypeController::class, 'show']);
    Route::put('/benefit-types/{benefit_type}', [BenefitTypeController::class, 'update']);
    Route::delete('/benefit-types/{benefit_type}', [BenefitTypeController::class, 'destroy']);

    Route::get('/members/{member}/benefits', [BenefitController::class, 'index']);
    Route::post('/members/{member}/benefits', [BenefitController::class, 'store']);
    Route::get('/members/{member}/benefits/{benefit}', [BenefitController::class, 'show']);
    Route::put('/members/{member}/benefits/{benefit}', [BenefitController::class, 'update']);
    Route::delete('/members/{member}/benefits/{benefit}', [BenefitController::class, 'destroy']);

    Route::get('/members/{member}/payments', [PaymentController::class, 'index']);
    Route::post('/members/{member}/payments', [PaymentController::class, 'store']);
    Route::get('/members/{member}/payments/outstanding', [PaymentController::class, 'outstanding']);
    Route::get('/payments', [PaymentController::class, 'search']);

    Route::prefix('reports')->group(function () {
        Route::get('/members', [ReportController::class, 'memberList']);
        Route::get('/members/active', [ReportController::class, 'activeMembers']);
        Route::get('/members/inactive', [ReportController::class, 'inactiveMembers']);
        Route::get('/members/deceased', [ReportController::class, 'deceasedMembers']);
        Route::get('/members/birthdays', [ReportController::class, 'birthdaysByMonth']);
        Route::get('/members/birthdays/export/pdf', [ReportController::class, 'exportBirthdaysPDF']);
        Route::get('/members/birthdays/export/excel', [ReportController::class, 'exportBirthdaysExcel']);
        Route::get('/members/export/pdf', [ReportController::class, 'exportMemberListPDF']);
        Route::get('/members/export/excel', [ReportController::class, 'exportMemberListExcel']);

        Route::get('/payments/monthly', [ReportController::class, 'monthlyCollection']);
        Route::get('/payments/history/{member}', [ReportController::class, 'paymentHistory']);
        Route::get('/payments/history/{member}/export/pdf', [ReportController::class, 'exportPaymentHistoryPDF']);
        Route::get('/payments/history/{member}/export/excel', [ReportController::class, 'exportPaymentHistoryExcel']);
        Route::get('/payments/unpaid', [ReportController::class, 'unpaidFees']);
        Route::get('/payments/unpaid/export/pdf', [ReportController::class, 'exportUnpaidFeesPDF']);
        Route::get('/payments/unpaid/export/excel', [ReportController::class, 'exportUnpaidFeesExcel']);
        Route::get('/payments/summary-month', [ReportController::class, 'collectionSummaryByMonth']);
        Route::get('/payments/summary-month/export/pdf', [ReportController::class, 'exportSummaryMonthPDF']);
        Route::get('/payments/summary-month/export/excel', [ReportController::class, 'exportSummaryMonthExcel']);
        Route::get('/payments/summary-year', [ReportController::class, 'collectionSummaryByYear']);
        Route::get('/payments/summary-year/export/pdf', [ReportController::class, 'exportSummaryYearPDF']);
        Route::get('/payments/summary-year/export/excel', [ReportController::class, 'exportSummaryYearExcel']);
        Route::get('/payments/monthly/export/pdf', [ReportController::class, 'exportMonthlyCollectionPDF']);
        Route::get('/payments/monthly/export/excel', [ReportController::class, 'exportMonthlyCollectionExcel']);

        Route::get('/benefits', [ReportController::class, 'benefitsReleased']);
        Route::get('/benefits/history/{member}', [ReportController::class, 'benefitHistory']);
        Route::get('/benefits/history/{member}/export/pdf', [ReportController::class, 'exportBenefitHistoryPDF']);
        Route::get('/benefits/history/{member}/export/excel', [ReportController::class, 'exportBenefitHistoryExcel']);
        Route::get('/benefits/summary-type', [ReportController::class, 'benefitsSummaryByType']);
        Route::get('/benefits/summary-type/export/pdf', [ReportController::class, 'exportBenefitsSummaryByTypePDF']);
        Route::get('/benefits/summary-type/export/excel', [ReportController::class, 'exportBenefitsSummaryByTypeExcel']);
        Route::get('/benefits/date-range', [ReportController::class, 'benefitsByDateRange']);
        Route::get('/benefits/date-range/export/pdf', [ReportController::class, 'exportBenefitsByDateRangePDF']);
        Route::get('/benefits/date-range/export/excel', [ReportController::class, 'exportBenefitsByDateRangeExcel']);
        Route::get('/benefits/export/pdf', [ReportController::class, 'exportBenefitsReleasedPDF']);
        Route::get('/benefits/export/excel', [ReportController::class, 'exportBenefitsReleasedExcel']);
    });

    Route::middleware('can:admin')->group(function () {
        Route::post('/password/change', [AuthController::class, 'changePassword']);

        Route::get('/backup', [BackupController::class, 'index']);
        Route::post('/backup', [BackupController::class, 'store']);
        Route::get('/backup/{id}/download', [BackupController::class, 'download']);
        Route::delete('/backup/{id}', [BackupController::class, 'destroy']);
        Route::post('/backup/restore', [BackupController::class, 'restore']);

        Route::get('/settings', [SettingController::class, 'index']);
        Route::put('/settings', [SettingController::class, 'update']);
        Route::post('/settings/logo', [SettingController::class, 'uploadLogo']);

        Route::get('/system/info', [SystemInfoController::class, 'index']);
    });
});
