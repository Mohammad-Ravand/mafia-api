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
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->foreignId('creator_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('scenario_id')->constrained('scenarios')->onDelete('cascade');
            $table->string('name', 60);
            $table->tinyInteger('status')->default(1)->comment('1=>waiting,2=>processing,3=>ended');
            $table->string('code', 30)->unique();
            $table->integer('turn_time');
            $table->integer('player_count');
            $table->integer('citizen_count');
            $table->integer('mafia_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
