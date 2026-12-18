<?php

namespace App\Services;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Lang;

class SiteTranslations
{
    /** @return array<string, array{en: string, bn: string}> */
    public function defaults(): array
    {
        $english = array_filter(Arr::dot(require lang_path('en/site.php')), is_string(...));
        $bangla = array_filter(Arr::dot(require lang_path('bn/site.php')), is_string(...));
        $defaults = [];

        foreach (array_unique([...array_keys($english), ...array_keys($bangla)]) as $key) {
            $defaults[$key] = [
                'en' => $english[$key] ?? '',
                'bn' => $bangla[$key] ?? '',
            ];
        }

        return $defaults;
    }

    /** @return array<string, array{en: string|null, bn: string|null}> */
    public function overrides(): array
    {
        return DB::table('site_translations')->get()->mapWithKeys(
            fn (object $row): array => [
                $row->translation_key => ['en' => $row->en, 'bn' => $row->bn],
            ],
        )->all();
    }

    /** @param array{en: string|null, bn: string|null} $values */
    public function save(string $key, array $values): void
    {
        $defaults = $this->defaults()[$key];

        foreach (['en', 'bn'] as $locale) {
            if ($values[$locale] === $defaults[$locale]) {
                $values[$locale] = null;
            }
        }

        if ($values['en'] === null && $values['bn'] === null) {
            DB::table('site_translations')->where('translation_key', $key)->delete();

            return;
        }

        DB::table('site_translations')->upsert(
            [['translation_key' => $key, ...$values]],
            ['translation_key'],
            ['en', 'bn'],
        );
    }

    public function apply(): void
    {
        $overrides = $this->overrides();
        if ($overrides === []) {
            return;
        }

        $defaults = $this->defaults();
        foreach (['en', 'bn'] as $locale) {
            // Loading the original group first preserves nested arrays and unchanged keys.
            Lang::load('*', 'site', $locale);
            $lines = [];
            foreach (array_intersect_key($overrides, $defaults) as $key => $values) {
                if ($values[$locale] !== null) {
                    $lines['site.'.$key] = $values[$locale];
                }
            }
            Lang::addLines($lines, $locale);
        }
    }
}
