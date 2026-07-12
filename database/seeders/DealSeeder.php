<?php

namespace Database\Seeders;

use App\Models\BuyerProfile;
use App\Models\Contract;
use App\Models\Deal;
use App\Models\Evaluation;
use App\Models\NdaSignature;
use App\Models\Request;
use App\Models\SupplierProfile;
use Illuminate\Database\Seeder;

class DealSeeder extends Seeder
{
    public function run(): void
    {
        $requestsWithOffers = Request::query()
            ->whereIn('status', ['published', 'closed'])
            ->whereHas('offers')
            ->with('offers')
            ->get();

        foreach ($requestsWithOffers as $request) {
            // مش كل طلب فيه عروض بينتهي بصفقة — محاكاة أقرب للواقع
            if (! fake()->boolean(60)) {
                continue;
            }

            $offer = $request->offers->where('status', 'pending')->random()
                ?? $request->offers->random();

            $offer->update(['status' => 'accepted', 'responded_at' => now()]);

            $request->offers()->where('id', '!=', $offer->id)->update([
                'status' => 'rejected',
                'responded_at' => now(),
            ]);

            $request->update(['status' => 'closed']);

            $dealStatus = fake()->randomElement([
                'awaiting_contract', 'in_progress', 'in_progress',
                'delivered', 'completed', 'completed', 'completed', 'disputed',
            ]);

            $deal = Deal::create([
                'reference_no' => 'DEAL-'.fake()->unique()->numerify('######'),
                'request_id' => $request->id,
                'offer_id' => $offer->id,
                'buyer_profile_id' => $request->buyer_profile_id,
                'supplier_profile_id' => $offer->supplier_profile_id,
                'final_price' => $offer->price,
                'final_duration_days' => $offer->duration_days,
                'status' => $dealStatus,
                'started_at' => in_array($dealStatus, ['in_progress', 'delivered', 'completed', 'disputed'], true)
                    ? now()->subDays(random_int(5, 30))
                    : null,
                'delivered_at' => in_array($dealStatus, ['delivered', 'completed'], true)
                    ? now()->subDays(random_int(1, 4))
                    : null,
                'completed_at' => $dealStatus === 'completed' ? now() : null,
            ]);

            $this->createContracts($deal, $dealStatus);

            if ($dealStatus === 'completed') {
                $this->createEvaluation($deal);
            }
        }

        $this->recalculateDenormalizedFields();
    }

    private function createContracts(Deal $deal, string $dealStatus): void
    {
        if ($dealStatus === 'awaiting_contract') {
            return; // لسا ما بدأ أي عقد فعليًا
        }

        $buyerUserId = $deal->buyerProfile->user_id;
        $supplierUserId = $deal->supplierProfile->user_id;

        // NDA أولًا، موقّع من الطرفين
        $nda = Contract::factory()->for($deal)->nda()->fullySigned()->create();
        NdaSignature::factory()->for($nda, 'contract')->create(['user_id' => $buyerUserId]);
        NdaSignature::factory()->for($nda, 'contract')->create(['user_id' => $supplierUserId]);

        // عقد التنفيذ
        $executionStatus = match ($dealStatus) {
            'in_progress', 'delivered', 'completed', 'disputed' => 'fully_signed',
            default => fake()->randomElement(['draft', 'awaiting_buyer', 'awaiting_supplier']),
        };

        Contract::factory()->for($deal)->executionContract()->create(['status' => $executionStatus]);
    }

    private function createEvaluation(Deal $deal): void
    {
        Evaluation::query()->firstOrCreate(
            ['deal_id' => $deal->id],
            [
                'buyer_profile_id' => $deal->buyer_profile_id,
                'supplier_profile_id' => $deal->supplier_profile_id,
                'rating' => random_int(3, 5),
                'comment' => fake()->optional(0.7)->paragraph(),
                'is_visible' => true,
            ]
        );
    }

    private function recalculateDenormalizedFields(): void
    {
        // Observers الرسمية لتحديث هذه الحقول لسا ما اتبنت (راجع المهام المعلّقة) —
        // هون بنعمل الحساب يدويًا مرة وحدة بعد إنشاء كل الصفقات والتقييمات.
        BuyerProfile::query()->each(function (BuyerProfile $buyer) {
            $buyer->update([
                'total_deals_completed' => $buyer->deals()->where('status', 'completed')->count(),
            ]);
        });

        SupplierProfile::query()->each(function (SupplierProfile $supplier) {
            $totalEvaluations = $supplier->evaluationsReceived()->count();
            $avgRating = $supplier->evaluationsReceived()->avg('rating');

            $supplier->update([
                'total_evaluations' => $totalEvaluations,
                'average_rating' => $totalEvaluations > 0 ? round($avgRating, 2) : 0,
            ]);
        });
    }
}
