<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nda_signatures', function (Blueprint $table) {
            $table->id();

            $table->foreignId('contract_id')
                ->constrained('contracts')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete(); // من وقّع (مورد أو مشتري)

            $table->string('signature_image_path')->nullable(); // صورة التوقيع المرفوعة/المُولَّدة
            $table->string('ip_address', 45)->nullable();       // لإثبات هوية التوقيع
            $table->string('user_agent')->nullable();

            $table->timestamp('signed_at');

            $table->timestamps();

            // كل مستخدم يوقّع مرة واحدة فقط على نفس العقد
            $table->unique(['contract_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nda_signatures');
    }
};
