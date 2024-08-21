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
        Schema::create('participants', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('game_id')->constrained('games');
            $table->foreignUuid('player_id')->constrained('players');
            $table->string('playerId');
            $table->integer('gamescore');
            $table->integer('playerplacement');
            $table->integer('teamplacement');
            $table->integer('totaltimestunned');
            $table->integer('totalpoweruppickups');
            $table->integer('totalpowerupactivations');
            $table->integer('totaltitelcleaned');
            $table->integer('totaltitlescoloured');
            $table->integer('totaltilesstolen');
            $table->integer('totaltileslocked');
            $table->integer('totaltilescolouredforopponnents');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participants');
    }
};
