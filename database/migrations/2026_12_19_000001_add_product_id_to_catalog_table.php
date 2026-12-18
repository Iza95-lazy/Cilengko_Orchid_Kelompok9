<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Hubungkan catalog ke products lewat product_id agar relasi tidak bergantung pada nama produk.
     */
    public function up(): void
    {
        Schema::table('catalog', function (Blueprint $table) {
            $table->foreignId('product_id')
                ->nullable()
                ->after('id_produk')
                ->constrained('products')
                ->nullOnDelete();
        });

        // Backfill data lama: cocokkan nama produk yang sama satu kali saja.
        DB::table('catalog')
            ->whereNull('product_id')
            ->orderBy('id_produk')
            ->get(['id_produk', 'nama_produk'])
            ->each(function ($catalog) {
                $productId = DB::table('products')
                    ->where('name', $catalog->nama_produk)
                    ->value('id');

                if ($productId) {
                    DB::table('catalog')
                        ->where('id_produk', $catalog->id_produk)
                        ->update(['product_id' => $productId]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('catalog', function (Blueprint $table) {
            $table->dropConstrainedForeignId('product_id');
        });
    }
};
