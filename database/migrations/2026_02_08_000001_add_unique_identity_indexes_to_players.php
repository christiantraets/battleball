<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('players', function (Blueprint $table) {
            $table->unique('bouncerPlayerId', 'players_bouncerplayerid_unique');
            $table->unique('habboId', 'players_habboid_unique');
        });
    }

    public function down(): void
    {
        Schema::table('players', function (Blueprint $table) {
            $table->dropUnique('players_bouncerplayerid_unique');
            $table->dropUnique('players_habboid_unique');
        });
    }
};
