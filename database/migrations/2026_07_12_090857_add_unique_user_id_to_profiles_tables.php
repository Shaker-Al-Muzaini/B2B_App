<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('supplier_profiles', function (Blueprint $table) {
            $table->unique('user_id', 'supplier_profiles_user_id_unique');
        });

        Schema::table('buyer_profiles', function (Blueprint $table) {
            $table->unique('user_id', 'buyer_profiles_user_id_unique');
        });
    }

    public function down(): void
    {
        Schema::table('supplier_profiles', function (Blueprint $table) {
            $table->dropUnique('supplier_profiles_user_id_unique');
        });

        Schema::table('buyer_profiles', function (Blueprint $table) {
            $table->dropUnique('buyer_profiles_user_id_unique');
        });
    }
};
