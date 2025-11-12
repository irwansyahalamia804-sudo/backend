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
        Schema::create('rental', function (Blueprint $table) {
            $table->string("rental_id", 36)->primary()->nullable(false);
            $table->string("rental_user_id", 16)->nullable(false);
            $table->string("barang_id", 36)->nullable(false); // Tambahkan field barang_id
            $table->integer("quantity")->default(1)->nullable(false); // Tambahkan field quantity
            $table->date("rental_mulai")->nullable(false);
            $table->date("rental_selesai")->nullable(false);
            $table->enum("rental_status", ['menunggu', 'sedang disewa', 'selesai disewa', 'gagal'])->default('menunggu')->nullable(false);
            $table->decimal("rental_total_harga", 10, 2)->nullable(false);
            $table->text("rental_catatan")->nullable();
            $table->timestamps();

            $table->foreign('rental_user_id')->references('user_id')->on('user')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('barang_id')->references('barang_id')->on('barang')->onDelete('cascade')->onUpdate('cascade'); // Foreign key ke barang
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};