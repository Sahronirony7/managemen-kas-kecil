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
        Schema::create('cash_requests', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->decimal('amount', 15, 2);
    $table->text('purpose');
    $table->enum('status', ['pending', 'verified', 'approved', 'rejected'])
          ->default('pending');
    $table->foreignId('approved_by_bendahara')->nullable()->constrained('users');
    $table->foreignId('approved_by_ketua')->nullable()->constrained('users');
    $table->timestamps();
});


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_requests');
    }
};
