<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buyer_profiles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // بيانات الشركة/الفرد
            $table->string('company_name')->nullable(); // قد يكون فردًا وليس شركة
            $table->enum('entity_type', ['individual', 'company'])->default('individual');
            $table->string('commercial_registration')->nullable();
            $table->string('national_id')->nullable();

            $table->text('address')->nullable();

            // حالة التوثيق (KYC) - نفس منطق المورد
            $table->enum('verification_status', ['not_submitted', 'pending', 'approved', 'rejected'])
                ->default('not_submitted');
            $table->text('rejection_reason')->nullable();
            $table->timestamp('verified_at')->nullable();

            // إحصائيات denormalized لتسريع لوحة التحكم
            $table->unsignedInteger('total_requests')->default(0);
            $table->unsignedInteger('total_deals_completed')->default(0);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buyer_profiles');
    }
};
