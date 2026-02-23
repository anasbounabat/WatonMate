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
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('ghost_expires_at')->nullable();
            $table->string('current_mood')->nullable(); // happy, tired, music, study...
            $table->integer('weekly_km')->default(0);
            $table->integer('trips_count')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['ghost_expires_at', 'current_mood', 'weekly_km', 'trips_count']);
        });
    }
};
