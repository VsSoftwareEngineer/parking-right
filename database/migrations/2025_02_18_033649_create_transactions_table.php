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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transactionId');
            $table->string('machineId');
            $table->string('mop');
            $table->string('txnType');
            $table->string('approval');
            $table->integer('txnId');
            $table->decimal('amount', 10, 4);
            $table->timestamp('txnTime');
            $table->timestamp('txnExpiry');
            $table->string('plate')->nullable();
            $table->string('cardType')->nullable();
            $table->string('cardNumber')->nullable();
            $table->string('authCode')->nullable();
            $table->string('DpsTxnRef')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
