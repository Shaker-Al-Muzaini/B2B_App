<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();

            $table->string('reference_no')->unique(); // CNT-2026-00001

            $table->foreignId('deal_id')
                ->constrained('deals')
                ->restrictOnDelete();

            // نوع الملف: عقد تنفيذ أو NDA (نفس الجدول يخدم الاثنين لتوحيد دورة التوقيع)
            $table->enum('type', ['nda', 'execution_contract'])->default('execution_contract');

            $table->string('file_path'); // مسار PDF المولَّد
            $table->string('file_hash')->nullable(); // بصمة SHA-256 للملف الموقَّع (سلامة المستند)

            $table->enum('status', [
                'draft',              // تم توليده، بانتظار التوقيعات
                'awaiting_buyer',      // ينتظر توقيع المشتري
                'awaiting_supplier',   // ينتظر توقيع المورد
                'fully_signed',        // وقّع الطرفان
                'voided',              // أُلغي قبل الاكتمال
            ])->default('draft');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
