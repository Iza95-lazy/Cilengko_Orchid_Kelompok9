<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('testimoni', function (Blueprint $table) {
            $table->boolean('is_approved')->default(false)->after('rating');
            $table->text('admin_reply')->nullable()->after('is_approved');
        });

        // Ulasan yang sudah ada sebelum fitur moderasi dianggap sudah disetujui.
        DB::table('testimoni')->update(['is_approved' => true]);
    }

    public function down(): void
    {
        Schema::table('testimoni', function (Blueprint $table) {
            $table->dropColumn(['is_approved', 'admin_reply']);
        });
    }
};
