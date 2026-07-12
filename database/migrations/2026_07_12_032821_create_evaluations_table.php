<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('deal_id')
                ->constrained('deals')
                ->cascadeOnDelete();

            // المقيِّم (المشتري) والمقيَّم (المورد)
            $table->foreignId('buyer_profile_id')
                ->constrained('buyer_profiles')
                ->cascadeOnDelete();

            $table->foreignId('supplier_profile_id')
                ->constrained('supplier_profiles')
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('rating'); // من 1 إلى 5
            $table->text('comment')->nullable();

            // حالة ظهور التقييم (للإدارة صلاحية إخفاء تقييم مسيء دون حذفه نهائيًا)
            $table->boolean('is_visible')->default(true);
            $table->foreignId('hidden_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->text('hidden_reason')->nullable();

            $table->timestamps();

            // صفقة واحدة = تقييم واحد فقط (لا يمكن تقييم نفس الصفقة مرتين)
            $table->unique('deal_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
