<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shop_orders', function (Blueprint $table) {
            $table->boolean('agree_personal_data')->default(false)->after('user_id');
            $table->boolean('agree_mailing')->default(false)->after('agree_personal_data');
        });
    }

    public function down(): void
    {
        Schema::table('shop_orders', function (Blueprint $table) {
            $table->dropColumn(['agree_personal_data', 'agree_mailing']);
        });
    }
};
