<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('requests', function (Blueprint $table) {
            $table->id();

            $table->string('reference_no')->unique(); // رقم مرجعي (مثلاً REQ-2026-00001)

            $table->foreignId('buyer_profile_id')
                ->constrained('buyer_profiles')
                ->cascadeOnDelete();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->string('title');
            $table->text('description');

            // نطاق الميزانية (اختياري)
            $table->decimal('budget_min', 12, 2)->nullable();
            $table->decimal('budget_max', 12, 2)->nullable();

            $table->date('required_by')->nullable(); // الموعد المطلوب للتنفيذ
            $table->date('offers_deadline')->nullable(); // آخر موعد لاستقبال العروض

            // حالة الطلب
            $table->enum('status', [
                'draft',       // مسودة لم تُنشر بعد
                'published',   // منشور ويستقبل عروضًا
                'closed',      // أُغلق استقبال العروض (تم اختيار عرض)
                'cancelled',   // ألغاه المشتري
            ])->default('draft');

            $table->unsignedInteger('offers_count')->default(0); // denormalized

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('requests');
    }
};
