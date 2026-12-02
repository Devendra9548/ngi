<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // icon, email, phone, address jaise extra fields yahan JSON text me jaate hain
        Schema::table('home_items', function (Blueprint $t) {
            $t->text('meta')->nullable()->after('button_text');
        });
    }

    public function down(): void
    {
        Schema::table('home_items', function (Blueprint $t) {
            $t->dropColumn('meta');
        });
    }
};
