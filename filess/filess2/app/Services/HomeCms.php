<?php

namespace App\Services;

use App\Models\HomeContent;
use App\Models\HomeItem;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Fluent;

/**
 * Read-side helper used by blade views:
 *   $cms->get('about', 'heading', 'default')
 *   $cms->items('hero.slides')   // only active rows, sorted
 */
class HomeCms
{
    public const CACHE_KEY = 'home_cms_data';

    protected array $data;

    public function __construct()
    {
        try {
            $this->data = $this->load();
        } catch (\Throwable $e) {
            // migration abhi run nahi hua ho to site crash na ho, defaults dikhen
            $this->data = ['contents' => [], 'items' => []];
        }
    }

    protected function load(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            $contents = HomeContent::all()
                ->groupBy('section')
                ->map(fn ($g) => $g->pluck('value', 'key')->all())
                ->all();

            $items = HomeItem::where('is_active', true)
                ->orderBy('sort_order')->orderBy('id')->get()
                ->groupBy('section')
                ->map(fn ($g) => $g->map(fn ($r) => $r->toArray())->values()->all())
                ->all();

            return ['contents' => $contents, 'items' => $items];
        });
    }

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public function get(string $section, string $key, $default = '')
    {
        $v = $this->data['contents'][$section][$key] ?? null;
        return ($v === null || $v === '') ? $default : $v;
    }

    public function items(string $path)
    {
        // Fluent: kisi field ki value na ho to error ki jagah null milta hai
        return collect($this->data['items'][$path] ?? [])->map(function ($r) {
            $meta = is_array($r['meta'] ?? null) ? $r['meta'] : [];
            unset($r['meta']);
            return new Fluent($r + $meta);
        });
    }
}
