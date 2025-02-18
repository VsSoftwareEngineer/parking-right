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
        Schema::create('pbp_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('machineId');
            $table->unsignedInteger('txnId');
            $table->timestamp('purchaseTime');
            $table->timestamp('startTime');
            $table->timestamp('expiryTime');
            $table->string('plate');
            $table->enum('mop', ['Unknown', 'Cash', 'Phone', 'Credit Card']);
            $table->decimal('amount', 10, 4);
            $table->string('tariffType');
            $table->json('customData')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pbp_registrations');
    }
};
