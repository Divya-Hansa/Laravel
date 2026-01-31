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
        Schema::create('films', function (Blueprint $table) {
            $table->id();

            $table->unsignedInteger('swapi_id')->unique();
            $table->string('title');
            $table->string('episode_id')->nullable();
            $table->longText('opening_crawl')->nullable();
            $table->string('director')->nullable();
            $table->string('producer')->nullable();
            $table->string('release_date')->nullable();
            // $table->json('species')->nullable();
            // $table->json('vehicles')->nullable();
            // $table->json('starships')->nullable();
            // $table->json('characters')->nullable();
            // $table->json('planets')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('films');
    }
};
