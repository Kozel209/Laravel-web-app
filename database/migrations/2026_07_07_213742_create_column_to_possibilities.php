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
        Schema::create('possibilities', function (Blueprint $table) {
            $table->id();
            $table->string('description_uk', 120);
            $table->string('description_en', 120);
            $table->string('image');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('possibilities', function (Blueprint $table) {
            $table->dropColumn('description_uk');
            $table->dropColumn('description_en');
            $table->dropColumn('image');
        });
    }
};
