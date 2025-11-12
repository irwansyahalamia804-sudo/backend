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
        Schema::create('payment', function (Blueprint $table) {
            $table->string("payment_id", 16)->primary()->nullable(false);
            $table->string("payment_rental_id", 16)->nullable(false);
            $table->date("payment_tanggal", 16)->nullable(false);
            $table->decimal("payment_amount", 10, 2)->nullable(false);
            $table->enum("payment_method", ['credit_card', 'bank_transfer', 'e_wallet'])->default('bank_transfer')->nullable(false);
            $table->enum("payment_status", ['pending', 'completed', 'failed'])->default('pending')->nullable(false);
            $table->timestamps();

            $table->foreign('payment_rental_id')->references('rental_id')->on('rental')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};