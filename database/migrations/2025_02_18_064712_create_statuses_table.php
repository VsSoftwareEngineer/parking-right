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
            $table->string('machine_id');
            $table->enum('status', ['Inactive', 'OK', 'Warning', 'Error', 'Repair']);
            $table->timestamp('time')->useCurrent();
            $table->unsignedBigInteger('error_flags')->nullable(); // Stored as a 64-bit integer
            $table->unsignedBigInteger('warning_flags')->nullable(); // Stored as a 64-bit integer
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
