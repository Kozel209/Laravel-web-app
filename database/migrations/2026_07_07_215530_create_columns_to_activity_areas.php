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
        Schema::create('activity_areas', function (Blueprint $table) {
            $table->id();
            $table->string('title_uk', 60);
            $table->string('title_en', 60);
            $table->string('description_uk', 180);
            $table->string('description_en', 180);
            $table->string('image');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activity_areas', function (Blueprint $table) {
            $table->string('title_uk');
            $table->string('title_en');
            $table->string('description_uk');
            $table->string('description_en');
            $table->string('image');
        });
    }
};
