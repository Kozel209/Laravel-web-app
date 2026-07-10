<?php

namespace App\Traits;

// Traits for translate column

trait HasTranslate
{
    public function translate(string $field){
        // get locale(en or uk)
        $locale = app()->getLocale();

        // return field + locale(field_uk or field_en)
        return $this->attributes[$field . '_' . $locale]
            ?? $this->attributes[$field . '_uk']
            ?? null;
    }
}