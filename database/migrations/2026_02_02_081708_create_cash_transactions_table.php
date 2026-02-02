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
        Schema::create('cash_transactions', function (Blueprint $table) {
    $table->id();
    $table->enum('type', ['income', 'expense']);
    $table->decimal('amount', 15, 2);
    $table->text('description');
    $table->string('proof')->nullable(); // bukti pengeluaran
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_transactions');
    }
};
