<?php

namespace Database\Seeders;

use App\Models\BuyerProfile;
use App\Models\Category;
use App\Models\Offer;
use App\Models\Request;
use App\Models\SupplierProfile;
use Illuminate\Database\Seeder;

class RequestOfferSeeder extends Seeder
{
    public function run(): void
    {
        $buyers = BuyerProfile::query()->approved()->get();
        $childCategories = Category::query()->whereNotNull('parent_id')->get();
        $approvedSuppliers = SupplierProfile::query()->approved()->get();

        if ($buyers->isEmpty() || $approvedSuppliers->isEmpty()) {
            $this->command?->warn('تخطّي RequestOfferSeeder: لا يوجد مشترين/موردين موثّقين كفاية. شغّل CategorySeeder و UserSeeder أولًا.');

            return;
        }

        foreach ($buyers as $buyer) {
            $requestsCount = random_int(1, 3);

            for ($i = 0; $i < $requestsCount; $i++) {
                $status = fake()->randomElement(['draft', 'published', 'published', 'published', 'closed', 'cancelled']);

                $request = Request::factory()
                    ->for($buyer, 'buyerProfile')
                    ->create([
                        'category_id' => $childCategories->isNotEmpty()
                            ? $childCategories->random()->id
                            : Category::factory(),
                        'status' => $status,
                        'offers_deadline' => in_array($status, ['published', 'closed'], true)
                            ? fake()->dateTimeBetween('-2 weeks', '+3 weeks')
                            : null,
                    ]);

                if (in_array($status, ['published', 'closed'], true)) {
                    $offersCount = min(random_int(1, 4), $approvedSuppliers->count());
                    $suppliersForOffers = $approvedSuppliers->shuffle()->take($offersCount);

                    foreach ($suppliersForOffers as $supplier) {
                        Offer::factory()
                            ->for($request, 'request')
                            ->for($supplier, 'supplierProfile')
                            ->create();
                    }

                    // تحديث offers_count يدويًا (الـ Observer المسؤول عن هذا لسا ما اتبنى)
                    $request->update(['offers_count' => $request->offers()->count()]);
                }
            }

            // تحديث total_requests يدويًا لنفس السبب
            $buyer->update(['total_requests' => $buyer->requests()->count()]);
        }
    }
}
