<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\HasTranslate;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;

class News extends Model
{   
    use HasTranslate;

    use HasFactory;

    protected $fillable = ['title_uk', 'title_en', 'description_uk', 'description_en', 'content_uk', 'content_en', 'publishead_at'];

    protected $casts = [
    'publishead_at' => 'datetime',
    
];


    public $timestamps = false;


    public function category(){
        // Relation with category
        return $this->belongsTo(Category::class);
    }



    public function images(){
        // Relation with news images
        return $this->hasMany(NewsImage::class, 'news_id');
    }



    public function scopePublishead(Builder $query):Builder{
        // Filter get news where publishead_at is not null and less than or equal to now
        return $query->whereNotNull('publishead_at')->where('publishead_at', '<=', now()); 
    }



    public function scopeMain(Builder $query):Builder{
        // Filter for news where main_news first 
        return $query->orderByRaw('main_news DESC, publishead_at DESC');
    }



     public function getTitleAttribute()
    {
        return $this->translate('title');
    }



// Translate description and content based on locale

    public function getDescriptionAttribute()
    {   

        return $this->translate('description');
    }



    public function getContentAttribute()
    {
        return $this->translate('content');
    }


    

    public function getSlugAttribute(){
        // Translate slug based on locale
        return $this->translate('slug');
}



    protected static function booted(){
        // Generate slug for both languages when creating a news item
        static::creating(function($news){

            $news -> slug_uk = Str::slug($news -> title_uk);

            $titleForEnglishSlug = $news->title_en ? $news->title_en : $news->title_uk;

            $news -> slug_en = Str::slug($titleForEnglishSlug);
        });
        

        static::updating(function($news){
             if ($news->isDirty('title_uk')) {
            $news->slug_uk = Str::slug($news->title_uk);
        }

            if ($news->isDirty('title_en')) {
                $news->slug_en = Str::slug($news->title_en);
            }
    });
    }





}