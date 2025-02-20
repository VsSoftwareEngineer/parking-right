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
        Schema::create('statuses', function (Blueprint $table) {
            $table->id();
            $table->string('machineId');
            $table->enum('status', ['Inactive', 'OK', 'Warning', 'Error', 'Repair']);
            $table->timestamp('time')->useCurrent();
            $table->unsignedBigInteger('errorFlags')->nullable(); // Stored as a 64-bit integer
            $table->unsignedBigInteger('warningFlags')->nullable(); // Stored as a 64-bit integer
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('statuses');
    }
};
