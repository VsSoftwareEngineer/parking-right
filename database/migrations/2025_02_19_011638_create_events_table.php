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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('machineId');
            $table->timestamp('eventTime');
            $table->string('eventType');
            $table->string('eventLevel');
            $table->unsignedBigInteger('eventId');
            $table->string('eventName')->nullable(); // If configured
            $table->text('eventDetails')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
