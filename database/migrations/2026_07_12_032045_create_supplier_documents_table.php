<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supplier_documents', function (Blueprint $table) {
            $table->id();

            $table->foreignId('supplier_profile_id')
                ->constrained('supplier_profiles')
                ->cascadeOnDelete();

            // نوع المستند: سجل تجاري، هوية، شهادة ضريبية، إلخ
            $table->enum('type', [
                'commercial_registration',
                'national_id',
                'tax_certificate',
                'other',
            ]);

            $table->string('file_path');       // مسار الملف في التخزين (S3/local)
            $table->string('original_name');   // اسم الملف الأصلي كما رفعه المستخدم
            $table->unsignedInteger('file_size')->nullable(); // بالبايت

            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete(); // الأدمن الذي راجع المستند

            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier_documents');
    }
};
