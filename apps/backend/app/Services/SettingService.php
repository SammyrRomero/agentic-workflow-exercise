<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SettingService
{
    private const CACHE_KEY = 'settings.all';

    /** @return array<string, array<string, string|null>> */
    public function getAll(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            $settings = Setting::all();
            $grouped = [];

            foreach ($settings as $setting) {
                $group = $setting->group;
                if (! isset($grouped[$group])) {
                    $grouped[$group] = [];
                }
                $grouped[$group][$setting->key] = $setting->value;
            }

            return $grouped;
        });
    }

    /** @param array<string, string|null> $data */
    public function update(array $data): void
    {
        $knownGroups = [
            'association_name' => 'general',
            'association_address' => 'general',
            'contact_number' => 'general',
            'email_address' => 'general',
            'default_membership_fee' => 'payment',
            'currency_symbol' => 'payment',
        ];

        foreach ($data as $key => $value) {
            $group = $knownGroups[$key] ?? 'general';
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => $group],
            );
        }

        Cache::forget(self::CACHE_KEY);
    }

    /** @return array{message: string, logo_url: string} */
    public function uploadLogo(UploadedFile $file): array
    {
        $path = $file->store('logos', 'public');

        $url = Storage::url($path);

        Setting::updateOrCreate(
            ['key' => 'association_logo'],
            ['value' => $url, 'group' => 'general'],
        );

        Cache::forget(self::CACHE_KEY);

        return [
            'message' => 'Logo updated successfully.',
            'logo_url' => $url,
        ];
    }
}
