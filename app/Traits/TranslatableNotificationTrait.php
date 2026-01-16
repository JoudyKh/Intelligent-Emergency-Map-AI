<?php

namespace App\Traits;

use App\Enums\LocaleEnum;

trait TranslatableNotificationTrait
{
    /**
     * Get title for specific locale
     */
    public function getTitleForLocale(string $locale): string
    {
        return $this->getTitle($locale);
    }

    /**
     * Get description for specific locale
     */
    public function getDescriptionForLocale(string $locale): string
    {
        return $this->getBody($locale);
    }

    /**
     * Get all available locales
     */
    public function getAvailableLocales(): array
    {
        return LocaleEnum::all();
    }

    /**
     * Check if notification has translation for specific locale
     */
    public function hasTranslationForLocale(string $locale): bool
    {
        $title = $this->getTitle($locale);
        $body = $this->getBody($locale);
        
        return !empty($title) && !empty($body);
    }

    /**
     * Get all translations as array
     */
    public function getAllTranslations(): array
    {
        $translations = [];
        
        foreach (LocaleEnum::all() as $locale) {
            $translations[$locale] = [
                'title' => $this->getTitle($locale),
                'body' => $this->getBody($locale),
            ];
        }
        
        return $translations;
    }
}
