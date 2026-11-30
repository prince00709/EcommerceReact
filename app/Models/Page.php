<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\PreventDemoModeChanges;
use App;

class Page extends Model
{
  use PreventDemoModeChanges;

  public function getTranslation($field = '', $lang = false){
      $lang = $lang == false ? App::getLocale() : $lang;
      $page_translation = $this->page_translations()->where('lang', $lang)->first();
      $value = $page_translation != null ? $page_translation->$field : null;
      if ($value !== null && $value !== '') {
          return $value;
      }
      // Fallback: default language translation, then base column
      $defaultLang = env('DEFAULT_LANGUAGE', 'en');
      if ($lang !== $defaultLang) {
          $fallback = $this->page_translations()->where('lang', $defaultLang)->first();
          if ($fallback != null && $fallback->$field !== null && $fallback->$field !== '') {
              return $fallback->$field;
          }
      }
      return $this->$field;
  }

  public function page_translations(){
    return $this->hasMany(PageTranslation::class);
  }
}
