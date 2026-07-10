<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTranslate;

class Possibility extends Model
{
    public $timestamps = false;
    use HasTranslate;

    public function getDescriptionAttribute()
    {
        // get locale for field
        return $this->translate('description');
    }
}
