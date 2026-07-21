<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    /** @var array<int, array{key: string, value: string|null, group: string, description: string}> */
    private array $defaultSettings = [
        ['key' => 'association_name', 'value' => 'Senior Citizens Association', 'group' => 'general', 'description' => 'Display name of the association'],
        ['key' => 'association_address', 'value' => '', 'group' => 'general', 'description' => 'Physical address of the association'],
        ['key' => 'contact_number', 'value' => '', 'group' => 'general', 'description' => 'Primary contact phone number'],
        ['key' => 'email_address', 'value' => null, 'group' => 'general', 'description' => 'Contact email (optional)'],
        ['key' => 'association_logo', 'value' => null, 'group' => 'general', 'description' => 'Path to logo image file'],
        ['key' => 'default_membership_fee', 'value' => '0', 'group' => 'payment', 'description' => 'Default membership fee amount'],
        ['key' => 'currency_symbol', 'value' => '₱', 'group' => 'payment', 'description' => 'Currency symbol for monetary display'],
        ['key' => 'system_name', 'value' => 'Senior Citizens Association Management System', 'group' => 'system', 'description' => 'System display name'],
        ['key' => 'system_version', 'value' => '1.0.0', 'group' => 'system', 'description' => 'Application version'],
        ['key' => 'last_backup_at', 'value' => null, 'group' => 'system', 'description' => 'Timestamp of last successful backup'],
    ];

    public function run(): void
    {
        foreach ($this->defaultSettings as $setting) {
            Setting::firstOrCreate(
                ['key' => $setting['key']],
                $setting,
            );
        }
    }
}
