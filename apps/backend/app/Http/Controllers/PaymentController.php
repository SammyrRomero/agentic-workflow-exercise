<?php

namespace App\Http\Controllers;

use App\Http\Requests\RecordPaymentRequest;
use App\Models\Member;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(
        private readonly PaymentService $paymentService,
    ) {}

    public function index(Request $request, Member $member): JsonResponse
    {
        $perPage = min((int) $request->input('per_page', 20), 100);
        $year = $request->has('year') ? $request->integer('year') : null;
        $month = $request->has('month') ? $request->integer('month') : null;

        $history = $this->paymentService->getHistory($member->id, $perPage, $year, $month);

        $payments = $history['payments'];

        return response()->json([
            'success' => true,
            'data' => [
                'payments' => $payments->items(),
                'running_total' => $history['running_total'],
                'pagination' => [
                    'current_page' => $payments->currentPage(),
                    'last_page' => $payments->lastPage(),
                    'per_page' => $payments->perPage(),
                    'total' => $payments->total(),
                    'from' => $payments->firstItem(),
                    'to' => $payments->lastItem(),
                ],
            ],
            'error' => null,
        ]);
    }

    public function store(RecordPaymentRequest $request, Member $member): JsonResponse
    {
        $payment = $this->paymentService->recordPayment(
            $member,
            $request->validated(),
            $request->user()->id,
        );

        return response()->json([
            'success' => true,
            'data' => [
                'payment' => $payment,
            ],
            'error' => null,
        ], 201);
    }

    public function outstanding(Request $request, Member $member): JsonResponse
    {
        $year = $request->has('year') ? $request->integer('year') : null;
        $result = $this->paymentService->getOutstandingMonths($member, $year);

        return response()->json([
            'success' => true,
            'data' => [
                'outstanding_months' => $result['outstanding_months'],
                'years' => $result['years'],
                'fully_paid' => $result['fully_paid'],
                'total_due' => 0.00,
            ],
            'error' => null,
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $perPage = min((int) $request->input('per_page', 20), 100);

        $payments = $this->paymentService->searchPayments(
            $perPage,
            $request->has('year') ? $request->integer('year') : null,
            $request->has('month') ? $request->integer('month') : null,
            $request->input('member_name'),
            $request->input('member_number'),
            $request->input('date_from'),
            $request->input('date_to'),
        );

        return response()->json([
            'success' => true,
            'data' => [
                'payments' => $payments->items(),
                'pagination' => [
                    'current_page' => $payments->currentPage(),
                    'last_page' => $payments->lastPage(),
                    'per_page' => $payments->perPage(),
                    'total' => $payments->total(),
                    'from' => $payments->firstItem(),
                    'to' => $payments->lastItem(),
                ],
            ],
            'error' => null,
        ]);
    }
}
