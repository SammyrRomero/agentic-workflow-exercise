<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMemberRequest;
use App\Http\Requests\UpdateMemberRequest;
use App\Models\Member;
use App\Services\MemberService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function __construct(
        private readonly MemberService $memberService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $perPage = min((int) $request->input('per_page', 15), 100);
        $search = $request->input('search');
        $sortBy = in_array($request->input('sort_by'), ['name', 'psca_number', 'date_registered'], true)
            ? $request->input('sort_by')
            : 'date_registered';
        $sortOrder = in_array($request->input('sort_order'), ['asc', 'desc'], true)
            ? $request->input('sort_order')
            : 'desc';

        $members = $this->memberService->findAll($perPage, $search, $sortBy, $sortOrder);

        return response()->json([
            'success' => true,
            'data' => [
                'members' => $members->items(),
                'pagination' => [
                    'current_page' => $members->currentPage(),
                    'last_page' => $members->lastPage(),
                    'per_page' => $members->perPage(),
                    'total' => $members->total(),
                    'from' => $members->firstItem(),
                    'to' => $members->lastItem(),
                    'links' => $members->linkCollection()->toArray(),
                ],
            ],
            'error' => null,
        ]);
    }

    public function store(StoreMemberRequest $request): JsonResponse
    {
        $member = $this->memberService->create($request->validated());

        return response()->json([
            'success' => true,
            'data' => [
                'member' => $member,
            ],
            'error' => null,
        ], 201);
    }

    public function show(Member $member): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [
                'member' => $member,
            ],
            'error' => null,
        ]);
    }

    public function update(UpdateMemberRequest $request, Member $member): JsonResponse
    {
        $member = $this->memberService->update($member, $request->validated());

        return response()->json([
            'success' => true,
            'data' => [
                'member' => $member,
            ],
            'error' => null,
        ]);
    }

    public function destroy(Member $member): JsonResponse
    {
        $this->memberService->delete($member);

        return response()->json([
            'success' => true,
            'data' => [
                'message' => 'Member deleted successfully.',
            ],
            'error' => null,
        ]);
    }

    public function restore(int $id): JsonResponse
    {
        $member = $this->memberService->restore($id);

        if (! $member) {
            return response()->json([
                'success' => false,
                'data' => null,
                'error' => 'Member not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'member' => $member,
            ],
            'error' => null,
        ]);
    }
}
