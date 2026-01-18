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
        Schema::create('rentals', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained();
    $table->foreignId('drone_id')->constrained('drones')->onDelete('cascade');
    $table->date('start_date');
    $table->date('end_date');
    $table->integer('total_price');
    $table->string('payment_proof')->nullable();
    $table->enum('status', ['pending', 'confirmed', 'rented', 'returned', 'cancelled'])->default('pending');
    $table->timestamps();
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
