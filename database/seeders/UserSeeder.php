<?php

namespace Database\Seeders;

use App\Models\BuyerProfile;
use App\Models\Category;
use App\Models\SupplierDocument;
use App\Models\SupplierProfile;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // أدمن ثابت لتسهيل تسجيل الدخول أثناء التطوير
        User::factory()->admin()->active()->create([
            'name' => 'Admin User',
            'email' => 'admin@worldtechgate.test',
        ]);

        $categoryIds = Category::query()->pluck('id');

        // 10 موردين موثّقين (approved) بتقييمات
        collect(range(1, 10))->each(function () use ($categoryIds) {
            $profile = SupplierProfile::factory()
                ->approved()
                ->withRating()
                ->create([
                    'category_id' => $categoryIds->isNotEmpty() ? $categoryIds->random() : null,
                ]);

            $this->attachDocuments($profile, approved: true);
        });

        // 3 موردين بانتظار المراجعة
        collect(range(1, 3))->each(function () use ($categoryIds) {
            $profile = SupplierProfile::factory()
                ->pendingVerification()
                ->create([
                    'category_id' => $categoryIds->isNotEmpty() ? $categoryIds->random() : null,
                ]);

            $this->attachDocuments($profile, approved: false);
        });

        // موردين مرفوضين
        collect(range(1, 2))->each(function () use ($categoryIds) {
            $profile = SupplierProfile::factory()
                ->rejected()
                ->create([
                    'category_id' => $categoryIds->isNotEmpty() ? $categoryIds->random() : null,
                ]);

            $this->attachDocuments($profile, approved: false);
        });

        // مشترين موثّقين
        BuyerProfile::factory()->count(15)->approved()->create();

        // مشترين بانتظار المراجعة
        BuyerProfile::factory()->count(5)->pendingVerification()->create();
    }

    private function attachDocuments(SupplierProfile $profile, bool $approved): void
    {
        SupplierDocument::factory()
            ->count(random_int(1, 3))
            ->for($profile, 'supplierProfile')
            ->create([
                'status' => $approved ? 'approved' : 'pending',
            ]);
    }
}
