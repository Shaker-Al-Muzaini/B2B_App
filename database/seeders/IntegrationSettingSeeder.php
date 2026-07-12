<?php

namespace Database\Seeders;

use App\Models\IntegrationSetting;
use App\Models\User;
use Illuminate\Database\Seeder;

class IntegrationSettingSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('account_type', 'admin')->first();

        // service_type x environment = 4 توليفات ممكنة فقط بسبب unique(['service_type','environment'])
        IntegrationSetting::factory()->accounting()->create([
            'environment' => 'sandbox',
            'provider_name' => 'QuickBooks',
            'created_by' => $admin?->id,
        ]);

        IntegrationSetting::factory()->accounting()->production()->create([
            'provider_name' => 'QuickBooks',
            'created_by' => $admin?->id,
            'is_active' => false,
        ]);

        IntegrationSetting::factory()->sms()->create([
            'environment' => 'sandbox',
            'provider_name' => 'Twilio',
            'created_by' => $admin?->id,
        ]);

        IntegrationSetting::factory()->sms()->production()->syncSucceeded()->create([
            'provider_name' => 'Twilio',
            'created_by' => $admin?->id,
        ]);
    }
}
