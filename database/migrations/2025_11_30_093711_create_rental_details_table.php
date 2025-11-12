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
        Schema::create('rental_detail', function (Blueprint $table) {
            $table->string('rental_detail_rental_id', 16)->nullable(false);
            $table->string('rental_detail_barang_id', 16)->nullable(false);

            // Foreign key to barang table
            $table->foreign('rental_detail_rental_id')->references('rental_id')->on('rental')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('rental_detail_barang_id')->references('barang_id')->on('barang')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rental_details');
    }
};