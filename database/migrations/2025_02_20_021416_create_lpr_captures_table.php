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
        Schema::create('lpr_captures', function (Blueprint $table) {
            $table->id();
            $table->uuid('captureId')->unique();
            $table->enum('direction', ['Entry', 'Exit', 'Unknown']);
            $table->boolean('active')->default(true);
            $table->string('entryMachineId')->nullable();
            $table->timestamp('entryTime')->nullable();
            $table->string('entryCameraName')->nullable();
            $table->string('exitMachineId')->nullable();
            $table->timestamp('exitTime')->nullable();
            $table->string('exitCameraName')->nullable();
            $table->string('tariffType')->nullable();
            $table->text('customData')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lpr_captures');
    }
};
