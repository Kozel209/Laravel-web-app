<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasTranslate;

class Category extends Model
{
    public $timestamps = false;

    use HasFactory;

    use HasTranslate;

    protected $fillable = ['title_uk', 'title_en'];


    public function getTitleAttribute(){
        return $this->translate('title');
    }



}
