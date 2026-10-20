<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;

class TranslationController extends Controller
{
    public function index()
    {
        $languagePath = resource_path('lang');
        $sourceLocale = 'en';
        $sourceFile = $languagePath . DIRECTORY_SEPARATOR . $sourceLocale . DIRECTORY_SEPARATOR . 'messages.php';
        $sourceMessages = $this->loadMessages($sourceFile);
        $sourceKeys = array_keys($this->flattenMessages($sourceMessages));

        $languages = collect(File::directories($languagePath))
            ->map(function (string $directory) use ($sourceKeys, $sourceLocale) {
                $locale = basename($directory);
                $messages = $this->loadMessages($directory . DIRECTORY_SEPARATOR . 'messages.php');
                $translated = $this->flattenMessages($messages);
                $translatedKeys = array_intersect($sourceKeys, array_keys($translated));
                $missingKeys = array_values(array_diff($sourceKeys, array_keys($translated)));
                $total = count($sourceKeys);
                $completed = count($translatedKeys);

                return [
                    'locale' => $locale,
                    'name' => $this->languageName($locale),
                    'completed' => $completed,
                    'total' => $total,
                    'missing' => count($missingKeys),
                    'percent' => $total > 0 ? (int) round(($completed / $total) * 100) : 0,
                    'isSource' => $locale === $sourceLocale,
                    'missingKeys' => $missingKeys,
                ];
            })
            ->filter(fn (array $language) => $language['total'] > 0)
            ->sortByDesc('percent')
            ->values();

        return view('translation', [
            'languages' => $languages,
            'sourceLocale' => $sourceLocale,
            'totalKeys' => count($sourceKeys),
        ]);
    }

    private function loadMessages(string $path): array
    {
        if (!File::exists($path)) {
            return [];
        }

        $messages = require $path;

        return is_array($messages) ? $messages : [];
    }

    private function flattenMessages(array $messages, string $prefix = ''): array
    {
        $flattened = [];

        foreach ($messages as $key => $value) {
            $fullKey = $prefix === '' ? (string) $key : $prefix . '.' . $key;

            if (is_array($value)) {
                $flattened += $this->flattenMessages($value, $fullKey);
                continue;
            }

            $flattened[$fullKey] = $value;
        }

        return $flattened;
    }

    private function languageName(string $locale): string
    {
        return [
            'ar' => 'العربية',
            'de' => 'Deutsch',
            'en' => 'English',
            'es' => 'Español',
            'fr' => 'Français',
            'id' => 'Bahasa Indonesia',
            'it' => 'Italiano',
            'pl' => 'Polski',
            'pt' => 'Português',
            'ru' => 'Русский',
            'tr' => 'Türkçe',
        ][$locale] ?? strtoupper($locale);
    }
}
