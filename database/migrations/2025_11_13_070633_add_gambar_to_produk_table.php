<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddGambarToProdukTable extends Migration
{
    public function up()
    {
        Schema::table('produk', function (Blueprint $table) {
            // Only add 'gambar' column if it doesn't already exist
            if (!Schema::hasColumn('produk', 'gambar')) {
                $table->string('gambar')->nullable()->after('diskon'); // Add gambar column after diskon
            }
        });
    }

    public function down()
    {
        Schema::table('produk', function (Blueprint $table) {
            // Drop the 'gambar' column if we rollback
            if (Schema::hasColumn('produk', 'gambar')) {
                $table->dropColumn('gambar');
            }
        });
    }
}
