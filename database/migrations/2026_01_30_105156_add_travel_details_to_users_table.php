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
            $table->string('current_destination')->nullable(); // Ex: "Châtelet les Halles"
            $table->string('current_line')->nullable();        // Ex: "RER A"
            $table->timestamp('travel_started_at')->nullable(); // Pour savoir si le trajet est récent
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['current_destination', 'current_line', 'travel_started_at']);
        });
    }
};
