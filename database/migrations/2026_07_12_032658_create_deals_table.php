<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deals', function (Blueprint $table) {
            $table->id();

            $table->string('reference_no')->unique(); // DEAL-2026-00001

            $table->foreignId('request_id')
                ->constrained('requests')
                ->restrictOnDelete();

            $table->foreignId('offer_id')
                ->constrained('offers')
                ->restrictOnDelete();

            $table->foreignId('buyer_profile_id')
                ->constrained('buyer_profiles')
                ->restrictOnDelete();

            $table->foreignId('supplier_profile_id')
                ->constrained('supplier_profiles')
                ->restrictOnDelete();

            // القيمة النهائية المتفق عليها (قد تختلف عن سعر العرض الأصلي بعد تفاوض)
            $table->decimal('final_price', 12, 2);
            $table->unsignedInteger('final_duration_days');

            // حالة الصفقة (دورة حياة كاملة)
            $table->enum('status', [
                'awaiting_contract',   // بانتظار توقيع NDA/العقد من الطرفين
                'in_progress',         // العقد موقّع، العمل جارٍ
                'delivered',           // المورد سلّم العمل
                'completed',           // المشتري أكّد الاستلام + تم التقييم
                'disputed',            // نزاع بين الطرفين
                'cancelled',           // أُلغيت الصفقة
            ])->default('awaiting_contract');

            $table->timestamp('started_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deals');
    }
};
