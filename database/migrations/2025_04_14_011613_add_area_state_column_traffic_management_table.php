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
        Schema::table('traffic_management', function (Blueprint $table) {
            // If you want to RENAME 'zone' to 'pbt', use renameColumn()
            $table->renameColumn('zone', 'pbt');

            // Add new nullable columns
            $table->string('area')->nullable();
            $table->string('state')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('traffic_management', function (Blueprint $table) {
            // Rename 'pbt' back to 'zone'
            $table->renameColumn('pbt', 'zone');

            // Drop the new columns
            $table->dropColumn(['area', 'state']);
        });
    }
};
