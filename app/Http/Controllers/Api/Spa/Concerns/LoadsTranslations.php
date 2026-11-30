<?php

namespace App\Http\Controllers\Api\Spa\Concerns;

use App\Models\Translation;
use Illuminate\Support\Facades\Cache;

trait LoadsTranslations
{
    protected function translationMap(string $lang): array
    {
        $lang = trim($lang) !== '' ? $lang : 'en';

        return Cache::rememberForever("translations-{$lang}", function () use ($lang) {
            return Translation::where('lang', $lang)->pluck('lang_value', 'lang_key')->toArray();
        });
    }

    protected function translationsPayload(string $locale): array
    {
        $localeMap = $this->translationMap($locale);
        $fallbackMap = $locale === 'en' ? [] : $this->translationMap('en');

        return [
            'translations' => $localeMap,
            'translations_fallback' => $fallbackMap,
        ];
    }
}
