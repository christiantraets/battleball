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
        Schema::create('player_stat_corrections', function (Blueprint $table) {
            $table->id();
            $table->uuid('player_id');
            $table->foreignId('tournament_id');
            $table->string('type'); // bijv: 'elo', 'gamescore', 'tileslocked', ...
            $table->integer('value'); // positief of negatief
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('player_stat_corrections');
    }
};
