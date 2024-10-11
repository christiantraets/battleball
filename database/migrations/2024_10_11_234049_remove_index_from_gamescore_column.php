<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->dropIndex(['gamescore']); // Verwijder de index van de kolom 'gamescore'
        });
    }

    public function down()
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->index('gamescore'); // Voeg de index opnieuw toe in de down-methode
        });
    }

};
