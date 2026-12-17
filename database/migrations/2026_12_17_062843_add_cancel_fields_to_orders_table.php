<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->text('cancel_reason')->nullable()->after('order_status');
            $table->timestamp('cancel_requested_at')->nullable()->after('cancel_reason');
            $table->string('refund_status')->default('none')->after('cancel_requested_at');
            $table->timestamp('cancelled_at')->nullable()->after('refund_status');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['cancel_reason', 'cancel_requested_at', 'refund_status', 'cancelled_at']);
        });
    }
};