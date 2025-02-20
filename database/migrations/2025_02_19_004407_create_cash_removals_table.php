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
        Schema::create('cash_removals', function (Blueprint $table) {
            $table->id();
            $table->string('machineId');
            $table->integer('sequenceNumber');
            $table->timestamp('removalTime');
            $table->decimal('amountCoins', 10, 2)->default(0);
            $table->decimal('amountNotes', 10, 2)->default(0);
            $table->integer('tinRemoved')->nullable();
            $table->integer('tinInserted')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_removals');
    }
};
