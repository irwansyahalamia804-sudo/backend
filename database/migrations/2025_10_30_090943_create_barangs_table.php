<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('barang', function (Blueprint $table) {
            $table->string('barang_id', 36)->primary()->nullable(false);
            $table->string('barang_nama', 100)->nullable(false);
            $table->integer('barang_stok')->nullable(false);
            $table->decimal('barang_harga_sewa', 10, 2)->default(1000)->nullable(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barangs');
    }
};