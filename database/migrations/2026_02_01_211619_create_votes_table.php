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
        Schema::create('votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained('games')->onDelete('cascade');
            $table->foreignId('game_turn_id')->constrained('game_turns')->onDelete('cascade');
            $table->foreignId('voter_id')->constrained('players')->onDelete('cascade');
            $table->foreignId('voted_id')->constrained('players')->onDelete('cascade');
            $table->tinyInteger('type')->comment('1 -> defending, 2-> final');
            $table->boolean('is_accepted')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('votes');
    }
};
