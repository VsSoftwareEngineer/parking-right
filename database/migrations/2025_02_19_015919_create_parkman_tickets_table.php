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
        Schema::create('parkman_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticketId')->unique();
            $table->string('generationMethod');
            $table->string('machineId')->nullable();
            $table->timestamp('received')->nullable();
            $table->timestamp('dateVisited')->nullable();
            $table->timestamp('closedTicket')->nullable();
            $table->timestamp('ezicomStatusChange')->nullable();
            $table->integer('travelTime')->nullable();
            $table->integer('travelDistance')->nullable();
            $table->string('technician')->nullable();
            $table->decimal('amountCoinsFound', 10, 2)->nullable();
            $table->decimal('auditAmountIfReset', 10, 2)->nullable();
            $table->text('partsUsed')->nullable();
            $table->text('faultsFound')->nullable();
            $table->text('actionsTaken')->nullable();
            $table->string('ticketStatus')->default('open');
            $table->integer('labourHours')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parkman_tickets');
    }
};
