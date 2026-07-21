<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBenefitTypeRequest;
use App\Http\Requests\UpdateBenefitTypeRequest;
use App\Models\BenefitType;
use App\Services\BenefitTypeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BenefitTypeController extends Controller
{
    public function __construct(
        private readonly BenefitTypeService $benefitTypeService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $perPage = min((int) $request->input('per_page', 20), 100);
        $search = $request->input('search');

        $benefitTypes = $this->benefitTypeService->findAll($perPage, $search);

        return response()->json([
            'success' => true,
            'data' => [
                'benefit_types' => $benefitTypes->items(),
                'pagination' => [
                    'current_page' => $benefitTypes->currentPage(),
                    'last_page' => $benefitTypes->lastPage(),
                    'per_page' => $benefitTypes->perPage(),
                    'total' => $benefitTypes->total(),
                    'from' => $benefitTypes->firstItem(),
                    'to' => $benefitTypes->lastItem(),
                    'links' => $benefitTypes->linkCollection()->toArray(),
                ],
            ],
            'error' => null,
        ]);
    }

    public function store(StoreBenefitTypeRequest $request): JsonResponse
    {
        $benefitType = $this->benefitTypeService->create($request->validated());

        return response()->json([
            'success' => true,
            'data' => [
                'benefit_type' => $benefitType,
            ],
            'error' => null,
        ], 201);
    }

    public function show(BenefitType $benefitType): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [
                'benefit_type' => $benefitType->loadCount('benefits'),
            ],
            'error' => null,
        ]);
    }

    public function update(UpdateBenefitTypeRequest $request, BenefitType $benefitType): JsonResponse
    {
        $benefitType = $this->benefitTypeService->update($benefitType, $request->validated());

        return response()->json([
            'success' => true,
            'data' => [
                'benefit_type' => $benefitType,
            ],
            'error' => null,
        ]);
    }

    public function destroy(BenefitType $benefitType): JsonResponse
    {
        $result = $this->benefitTypeService->delete($benefitType);

        return response()->json([
            'success' => true,
            'data' => $result,
            'error' => null,
        ]);
    }
}
