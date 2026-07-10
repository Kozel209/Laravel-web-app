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
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->string('title_uk', 60)->unique();
            $table->string('title_en', 60)->unique();
            $table->string('description_uk', 180);
            $table->string('description_en', 180);
            $table->text('content_uk');
            $table->text('content_en');
            $table->string('image');
            $table->dateTime('publishead_at') -> nullable();
            $table->boolean('main_news') -> default(false);
            $table->string('slug_uk')->unique()->nullable();
            $table->string('slug_en')->unique()->nullable();
            $table->timestamps();

            $table -> foreignId('category_id')
            ->constrained()
            ->onDelete('cascade');


            $table->fullText(['title_uk', 'title_en', 'description_uk', 'description_en', 'content_uk', 'content_en'], 'search_fulltext');
           
            
        }
        );

         
    }

    /**
     * Reverse the migrations.
    //  */
    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->dropColumn('title_uk');
            $table->dropColumn('title_en');
            $table->dropColumn('description_uk');
            $table->dropColumn('description_en');
            $table->dropColumn('content_uk');
            $table->dropColumn('content_en');
            $table->dropColumn('publishead_at');
            $table->dropColumn('main_news');
            $table->dropColumn('slug_uk');
            $table->dropColumn('slug_en');
            $table->dropColumn('category_id');
            $table->dropColumn('image');
            $table->dropFullText('search_fulltext');
            
           
        });
    }
};
