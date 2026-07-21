<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateSettingsRequest;
use App\Services\SettingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function __construct(
        private readonly SettingService $settingService,
    ) {}

    public function index(): JsonResponse
    {
        $settings = $this->settingService->getAll();

        return response()->json([
            'success' => true,
            'data' => ['settings' => $settings],
            'error' => null,
        ]);
    }

    public function update(UpdateSettingsRequest $request): JsonResponse
    {
        $this->settingService->update($request->validated());

        return response()->json([
            'success' => true,
            'data' => ['message' => 'Settings updated successfully.'],
            'error' => null,
        ]);
    }

    public function uploadLogo(Request $request): JsonResponse
    {
        $request->validate([
            'logo' => 'required|image|mimes:jpg,png,gif|max:2048',
        ]);

        $result = $this->settingService->uploadLogo($request->file('logo'));

        return response()->json([
            'success' => true,
            'data' => $result,
            'error' => null,
        ]);
    }
}
