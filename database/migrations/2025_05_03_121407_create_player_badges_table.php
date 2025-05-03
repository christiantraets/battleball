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
        Schema::create('player_badges', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('player_id')->constrained()->cascadeOnDelete();
            $table->string('badge_code');
            $table->foreign('badge_code')->references('code')->on('badges')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['player_id', 'badge_code']); // voorkomt dubbele opslag
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('player_badges');
    }
};
