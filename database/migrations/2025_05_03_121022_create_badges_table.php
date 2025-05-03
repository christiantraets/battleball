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
        Schema::create('badges', function (Blueprint $table) {
            $table->string('code')->primary(); // bijvoorbeeld: "ACH_RoomEntry8"
            $table->string('name')->nullable(); // bijvoorbeeld: "Room Raider VIII"
            $table->string('description')->nullable(); // bijvoorbeeld: "Je hebt 8 kamers bezocht."
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('badges');
    }
};
