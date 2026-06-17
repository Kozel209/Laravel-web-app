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
            $table->string('image') -> require();
            $table->string('title', 60) -> require();
            $table->string('description', 160) -> require();

           
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_areas');
    }
};
