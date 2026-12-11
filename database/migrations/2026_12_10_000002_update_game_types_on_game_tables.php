<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('game_items', function (Blueprint $table) {
            $table->string('game_type', 40)->change();
        });

        Schema::table('game_scores', function (Blueprint $table) {
            $table->string('game_type', 40)->change();
        });
    }

    public function down(): void
    {
        Schema::table('game_items', function (Blueprint $table) {
            $table->enum('game_type', ['tebak', 'kronologi'])->change();
        });

        Schema::table('game_scores', function (Blueprint $table) {
            $table->enum('game_type', ['tebak', 'kronologi'])->change();
        });
    }
};
