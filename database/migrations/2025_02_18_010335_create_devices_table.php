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
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->string('deviceId');
            $table->string('active')->default("Inactive");
            $table->string('machineId');
            $table->string('serialNumber');
            $table->string('description')->nullable();
            $table->string('model');
            $table->string('areaName');
            $table->string('precinctName');
            $table->string('locationName');
            $table->string('tariffName');
            $table->string('pbpZoneName')->nullable();
            $table->string('pbpLocationName')->nullable();
            $table->integer('controlledSpaces');
            $table->float('latitude')->nullable()->default(0);
            $table->float('longitude')->nullable()->default(0);
            $table->float('coinsTinSize');
            $table->float('notesTinSize')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};
