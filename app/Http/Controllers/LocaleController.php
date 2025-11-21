<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LocaleController extends Controller
{
    /**
     * Available languages
     */
    private array $availableLocales = [
        'en' => ['name' => 'English', 'flag' => '🇬🇧'],
        'es' => ['name' => 'Español', 'flag' => '🇪🇸'],
        'fr' => ['name' => 'Français', 'flag' => '🇫🇷'],
        'de' => ['name' => 'Deutsch', 'flag' => '🇩🇪'],
        'it' => ['name' => 'Italiano', 'flag' => '🇮🇹'],
        'pt' => ['name' => 'Português', 'flag' => '🇵🇹'],
        'ru' => ['name' => 'Русский', 'flag' => '🇷🇺'],
        'zh' => ['name' => '中文', 'flag' => '🇨🇳'],
        'ja' => ['name' => '日本語', 'flag' => '🇯🇵'],
        'ar' => ['name' => 'العربية', 'flag' => '🇸🇦'],
    ];

    /**
     * Switch application locale
     */
    public function switch(Request $request, string $locale)
    {
        if (! array_key_exists($locale, $this->availableLocales)) {
            abort(400, 'Invalid locale');
        }

        Session::put('locale', $locale);

        return redirect()->back();
    }

    /**
     * Get available locales
     */
    public function getAvailableLocales(): array
    {
        return $this->availableLocales;
    }
}
