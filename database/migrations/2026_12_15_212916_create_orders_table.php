<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('order_code')->unique();
            $table->string('business_name', 150);
            $table->string('contact_person', 120);
            $table->string('whatsapp', 30);
            $table->text('address');
            $table->string('city', 100);
            $table->string('postal_code', 20);
            $table->string('payment_method', 100);
            $table->unsignedBigInteger('subtotal')->default(0);
            $table->unsignedBigInteger('shipping_cost')->default(0);
            $table->unsignedBigInteger('total')->default(0);
            $table->unsignedInteger('total_pots')->default(0);
            $table->string('payment_status', 40)->default('pending_verification');
            $table->string('order_status', 40)->default('menunggu_validasi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};