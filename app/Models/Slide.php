<?php

namespace App\Models;
use App\Traits\HasTranslate;

use Illuminate\Database\Eloquent\Model;

class Slide extends Model
{
    public $timestamps = false;
    use HasTranslate;


     public function getTitleAttribute()
    {
        return $this->translate('title');
    }
}
