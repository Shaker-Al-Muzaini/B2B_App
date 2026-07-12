<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('request_id')
                ->constrained('requests')
                ->cascadeOnDelete();

            $table->foreignId('supplier_profile_id')
                ->constrained('supplier_profiles')
                ->cascadeOnDelete();

            $table->decimal('price', 12, 2);
            $table->unsignedInteger('duration_days'); // مدة التنفيذ المقترحة بالأيام
            $table->text('notes')->nullable();
            $table->json('attachments')->nullable(); // مصفوفة مسارات الملفات [{path, name, size}, ...]

            // حالة العرض
            $table->enum('status', [
                'pending',    // قيد المراجعة من المشتري
                'accepted',   // قُبل (يتحول إلى deal)
                'rejected',   // رفضه المشتري
                'withdrawn',  // سحبه المورد بنفسه
            ])->default('pending');

            $table->timestamp('responded_at')->nullable(); // وقت قبول/رفض المشتري

            $table->timestamps();
            $table->softDeletes();

            // مورد واحد لا يقدر يقدّم أكثر من عرض واحد نشط على نفس الطلب
            $table->unique(['request_id', 'supplier_profile_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
