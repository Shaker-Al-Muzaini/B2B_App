<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('integration_settings', function (Blueprint $table) {
            $table->id();

            // نوع الخدمة الخارجية
            $table->enum('service_type', ['accounting', 'sms'])->index();

            // اسم مزوّد الخدمة الفعلي (مثال: zoho_books, quickbooks, twilio, unifonic)
            $table->string('provider_name');

            // بيانات الاتصال بالـ API
            $table->text('api_key')->nullable();
            $table->text('api_secret')->nullable();
            $table->string('base_url')->nullable();

            // أي إعدادات إضافية خاصة بالمزوّد (sender_id, webhook_url, account_id...)
            $table->json('additional_settings')->nullable();

            $table->enum('environment', ['sandbox', 'production'])->default('production');
            $table->boolean('is_active')->default(true);

            // تتبع آخر عملية مزامنة
            $table->timestamp('last_synced_at')->nullable();
            $table->enum('last_sync_status', ['success', 'failed'])->nullable();
            $table->text('last_sync_message')->nullable();

            // من قام بإعداد/تعديل الإعداد
            $table->foreignId('created_by')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()
                ->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            // منع تكرار نفس الخدمة لنفس البيئة أكثر من مرة
            $table->unique(['service_type', 'environment']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('integration_settings');
    }
};
