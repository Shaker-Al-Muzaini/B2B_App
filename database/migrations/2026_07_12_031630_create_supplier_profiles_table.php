<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supplier_profiles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // بيانات الشركة/الفرد
            $table->string('company_name');
            $table->enum('entity_type', ['individual', 'company'])->default('individual');
            $table->string('commercial_registration')->nullable(); // رقم السجل التجاري إن وُجد
            $table->string('national_id')->nullable(); // للفرد المستقل

            $table->text('address')->nullable();
            $table->string('website')->nullable();

            $table->foreignId('category_id')
                ->nullable()
                ->constrained('categories')
                ->nullOnDelete(); // التخصص الرئيسي للمورد

            // حالة التوثيق (KYC)
            $table->enum('verification_status', ['not_submitted', 'pending', 'approved', 'rejected'])
                ->default('not_submitted');
            $table->text('rejection_reason')->nullable();
            $table->timestamp('verified_at')->nullable();

            // متوسط التقييم (denormalized لتسريع الاستعلامات، يُحدَّث تلقائيًا عبر Observer)
            $table->decimal('average_rating', 3)->default(0);
            $table->unsignedInteger('total_evaluations')->default(0);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier_profiles');
    }
};
