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
        Schema::create('characters_relations', function (Blueprint $table) {
            $table->foreignId('relation_id')->constrained('relation');
            $table->foreignId('character_one')->constrained('characters');
            $table->foreignId('character_two')->constrained('characters');
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('characters_relations');
    }
};
