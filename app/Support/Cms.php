<?php

namespace App\Support;

use App\Models\SiteContent;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

/**
 * Lightweight database-backed CMS store layered on top of config('kedia.*').
 * Customised keys in `site_contents` override defaults on every web request.
 */
class Cms
{
    private const CACHE_KEY = 'kedia.cms.overrides.v1';

    /** @var array<string, mixed>|null */
    private static ?array $defaults = null;

    /** Default hero configuration (merged alongside config/kedia.php keys). */
    public static function defaultHero(): array
    {
        return [
            'eyebrow' => 'Jaipur · Est. 1980 · JDA & RAJ-RERA Approved',
            'title_prefix' => 'Homes drawn',
            'title_accent' => 'with care,',
            'title_suffix' => 'built to last.',
            'subtitle' => (string) config('kedia.company.tagline'),
            'primary_cta' => 'Browse projects',
            'spotlight_badge' => 'Now booking',
        ];
    }

    /** Capture baseline config defaults before any runtime hydration overwrites them. */
    public static function defaults(): array
    {
        if (self::$defaults === null) {
            self::$defaults = config('kedia', []);
            self::$defaults['hero'] = self::defaultHero();
        }

        return self::$defaults;
    }

    /** Fetch a CMS block by key, merging DB override with config default where associative. */
    public static function get(string $key, mixed $fallback = null): mixed
    {
        $defaults = self::defaults();
        $base = $defaults[$key] ?? $fallback;
        $overrides = self::overrides();

        if (!array_key_exists($key, $overrides)) {
            return $base;
        }

        $value = $overrides[$key];
        if (is_array($base) && is_array($value) && !array_is_list($base)) {
            return array_replace_recursive($base, $value);
        }

        return $value;
    }

    /** Persist a CMS block to database, refresh runtime config and clear cache. */
    public static function set(string $key, mixed $payload, string $group = 'general'): SiteContent
    {
        // Prime defaults before mutating runtime config.
        self::defaults();

        $record = SiteContent::updateOrCreate(
            ['key' => $key],
            ['group' => $group, 'payload' => $payload]
        );

        self::forgetCache();
        self::applyKeyToConfig($key, $payload);

        return $record;
    }

    /** Remove DB override so the key reverts to config/kedia.php defaults. */
    public static function reset(string $key): void
    {
        $defaults = self::defaults();
        SiteContent::where('key', $key)->delete();
        self::forgetCache();

        if (array_key_exists($key, $defaults)) {
            config()->set("kedia.{$key}", $defaults[$key]);
        }
    }

    /** Return list of keys that currently have active database overrides. */
    public static function overriddenKeys(): array
    {
        return array_keys(self::overrides());
    }

    /** Hydrate Laravel's kedia config array from database overrides on each web request. */
    public static function hydrateConfig(): void
    {
        $defaults = self::defaults();
        $overrides = self::overrides();

        foreach ($overrides as $key => $payload) {
            self::applyKeyToConfig($key, $payload, $defaults);
        }
    }

    public static function forgetCache(): void
    {
        try {
            Cache::forget(self::CACHE_KEY);
        } catch (\Throwable) {
            // Ignore cache driver issues during CLI setup.
        }
    }

    private static function applyKeyToConfig(string $key, mixed $payload, ?array $defaults = null): void
    {
        $defaults ??= self::defaults();
        $base = $defaults[$key] ?? null;

        if (is_array($base) && is_array($payload) && !array_is_list($base)) {
            $merged = array_replace_recursive($base, $payload);
            config()->set("kedia.{$key}", $merged);
            return;
        }

        config()->set("kedia.{$key}", $payload);
    }

    /** @return array<string, mixed> */
    private static function overrides(): array
    {
        try {
            if (!Schema::hasTable('site_contents')) {
                return [];
            }

            return Cache::rememberForever(self::CACHE_KEY, function () {
                return SiteContent::query()
                    ->get(['key', 'payload'])
                    ->pluck('payload', 'key')
                    ->all();
            });
        } catch (\Throwable) {
            return [];
        }
    }

    /** List uploaded CMS media + curated project images for the admin media library. */
    public static function listMedia(): array
    {
        $items = [];

        $uploadDir = public_path('uploads/cms');
        if (File::isDirectory($uploadDir)) {
            foreach (File::files($uploadDir) as $file) {
                $rel = '/uploads/cms/' . $file->getFilename();
                $items[] = [
                    'url' => $rel,
                    'name' => $file->getFilename(),
                    'source' => 'Uploaded',
                    'size' => round($file->getSize() / 1024, 1) . ' KB',
                    'deletable' => true,
                ];
            }
        }

        $projectDir = public_path('uploads/projects');
        if (File::isDirectory($projectDir)) {
            foreach (File::files($projectDir) as $file) {
                $rel = '/uploads/projects/' . $file->getFilename();
                $items[] = [
                    'url' => $rel,
                    'name' => $file->getFilename(),
                    'source' => 'Project Upload',
                    'size' => round($file->getSize() / 1024, 1) . ' KB',
                    'deletable' => true,
                ];
            }
        }

        return array_reverse($items);
    }
}
