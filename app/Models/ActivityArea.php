<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTranslate;

class ActivityArea extends Model
{
    public $timestamps = false;
    use HasTranslate;

    public function getTitleAttribute()
    {
        return $this->translate('title');
    }

    public function getDescriptionAttribute()
    {
        return $this->translate('description');
    }


}
