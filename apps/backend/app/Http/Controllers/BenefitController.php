<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBenefitRequest;
use App\Models\Benefit;
use App\Models\Member;
use App\Services\BenefitService;
use Illuminate\Http\JsonResponse;

class BenefitController extends Controller
{
    public function __construct(
        private readonly BenefitService $benefitService,
    ) {}

    public function index(Member $member): JsonResponse
    {
        $benefits = $this->benefitService->getMemberBenefits($member->id);
        $totalCount = $this->benefitService->getTotalCount($member->id);
        $totalValue = $this->benefitService->getTotalValue($member->id);

        return response()->json([
            'success' => true,
            'data' => [
                'benefits' => $benefits,
                'total_benefits' => $totalCount,
                'total_value' => $totalValue,
            ],
            'error' => null,
        ]);
    }

    public function store(StoreBenefitRequest $request, Member $member): JsonResponse
    {
        $data = $request->validated();
        $data['member_id'] = $member->id;
        $data['benefit_value'] = $data['benefit_value'] ?? null;
        $data['remarks'] = $data['remarks'] ?? null;

        $benefit = $this->benefitService->record($data, $request->user()->id);

        $benefit->load(['benefitType:id,name', 'recorder:id,name']);

        return response()->json([
            'success' => true,
            'data' => [
                'benefit' => $benefit,
            ],
            'error' => null,
        ], 201);
    }

    public function show(Member $member, Benefit $benefit): JsonResponse
    {
        if ($benefit->member_id !== $member->id) {
            return response()->json([
                'success' => false,
                'data' => null,
                'error' => 'Benefit record not found.',
            ], 404);
        }

        $benefit->load(['benefitType:id,name', 'recorder:id,name']);

        return response()->json([
            'success' => true,
            'data' => [
                'benefit' => $benefit,
            ],
            'error' => null,
        ]);
    }

    public function update(StoreBenefitRequest $request, Member $member, Benefit $benefit): JsonResponse
    {
        if ($benefit->member_id !== $member->id) {
            return response()->json([
                'success' => false,
                'data' => null,
                'error' => 'Benefit record not found.',
            ], 404);
        }

        $data = $request->validated();
        $data['benefit_value'] = array_key_exists('benefit_value', $data) ? $data['benefit_value'] : $benefit->benefit_value;
        $data['remarks'] = array_key_exists('remarks', $data) ? $data['remarks'] : $benefit->remarks;

        $benefit = $this->benefitService->update($benefit, $data);

        return response()->json([
            'success' => true,
            'data' => [
                'benefit' => $benefit,
            ],
            'error' => null,
        ]);
    }

    public function destroy(Member $member, Benefit $benefit): JsonResponse
    {
        if ($benefit->member_id !== $member->id) {
            return response()->json([
                'success' => false,
                'data' => null,
                'error' => 'Benefit record not found.',
            ], 404);
        }

        $this->benefitService->delete($benefit);

        return response()->json([
            'success' => true,
            'data' => [
                'message' => 'Benefit record deleted successfully.',
            ],
            'error' => null,
        ]);
    }
}
