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
        Schema::create('species', function (Blueprint $table) {
            $table->id();

            $table->unsignedInteger('swapi_id')->unique();
            $table->string('name');
            $table->string('classification')->nullable();
            $table->string('average_height')->nullable();
            $table->string('designation')->nullable();
            $table->string('hair_color')->nullable();
            $table->string('skin_color')->nullable();
            $table->string('eye_color')->nullable();
            $table->string('average_lifespan')->nullable();
            // $table->string('homeworld')->nullable();
            $table->string('language')->nullable();
            // $table->json('people')->nullable();
            // $table->json('films')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('species');
    }
};
