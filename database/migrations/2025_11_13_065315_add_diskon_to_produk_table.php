<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom diskon ke tabel produk.
     */
    public function up(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            // Tambahkan hanya jika kolom belum ada
            if (!Schema::hasColumn('produk', 'diskon')) {
                $table->decimal('diskon', 5, 2)
                      ->nullable()
                      ->after('stok')
                      ->comment('Persentase diskon produk');
            }
        });
    }

    /**
     * Hapus kolom diskon jika migration di-rollback.
     */
    public function down(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            if (Schema::hasColumn('produk', 'diskon')) {
                $table->dropColumn('diskon');
            }
        });
    }
};
