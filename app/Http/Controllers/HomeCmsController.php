<?php

namespace App\Http\Controllers;

use App\Models\Affiliate;
use App\Models\Blog;
use App\Models\Contact;
use App\Models\HomeContent;
use App\Models\HomeItem;
use App\Services\HomeCms;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Admin side of the Home Page CMS.
 * Sab kuch config/home_cms.php se drive hota hai.
 */
class HomeCmsController extends Controller
{
    private const IMG_MIMES  = 'jpg,jpeg,png,webp,svg,gif,avif';
    private const HTML_TAGS  = '<strong><b><em><i><br><a><span><u>';
    private const RICH_TAGS  = '<strong><b><em><i><br><a><span><u><small><p><ul><ol><li><table><thead><tbody><tr><th><td><h3><h4><h5><blockquote><sup>';
    private const UPLOAD_DIR = 'uploads/home';

    /* ------------------------------------------------------------ pages */

    public function index(Request $r)
    {
        $pages = config('home_cms.pages');
        $page  = $r->query('page', 'home');
        abort_if(!isset($pages[$page]), 404);

        $all = config('home_cms.sections');
        $sections = [];
        foreach ($pages[$page]['sections'] as $key) {
            $sections[$key] = $all[$key];
        }

        $itemCounts = [];
        foreach (HomeItem::selectRaw('section, count(*) as c')->groupBy('section')->pluck('c', 'section') as $path => $c) {
            $s = Str::before($path, '.');
            $itemCounts[$s] = ($itemCounts[$s] ?? 0) + $c;
        }

        return view('admin.home.index', [
            'pages'      => $pages,
            'page'       => $page,
            'sections'   => $sections,
            'itemCounts' => $itemCounts,
            'updated'    => HomeContent::selectRaw('section, max(updated_at) as u')->groupBy('section')->pluck('u', 'section'),
            'stats'      => [
                'Blogs'    => Blog::count(),
                'Contacts' => Contact::count(),
                'Messages' => Affiliate::count(),
            ],
        ]);
    }

    public function edit(string $section)
    {
        $def = $this->definition($section);

        $groups = [];
        foreach ($def['groups'] ?? [] as $gk => $g) {
            $groups[$gk] = HomeItem::where('section', "$section.$gk")
                ->orderBy('sort_order')->orderBy('id')->get();
        }

        $pageKey = $this->pageOf($section);

        return view('admin.home.edit', [
            'pageKey' => $pageKey,
            'page'    => config("home_cms.pages.$pageKey"),
            'section' => $section,
            'def'     => $def,
            'groups'  => $groups,
            'values'  => HomeContent::where('section', $section)->pluck('value', 'key'),
        ]);
    }

    /* --------------------------------------------------- single content */

    public function saveContent(Request $r, string $section)
    {
        $def = $this->definition($section);

        $rules = [];
        foreach ($def['fields'] as $k => $f) {
            $rules[in_array($f['type'], ['image', 'video']) ? "files.$k" : "fields.$k"] = $this->rule($f['type']);
        }
        $r->validate($rules);

        foreach ($def['fields'] as $k => $f) {
            $row = HomeContent::firstOrNew(['section' => $section, 'key' => $k]);

            if (in_array($f['type'], ['image', 'video'])) {
                if ($r->hasFile("files.$k")) {
                    $row->value = $this->upload($r->file("files.$k"), $row->value);
                    $row->save();
                }
                continue;
            }

            $row->value = $this->clean($r->input("fields.$k"), $f['type']);
            $row->save();
        }

        HomeCms::flush();
        return back()->with('ok', 'Changes saved. Website par live ho gaya.');
    }

    /* ------------------------------------------------------ repeatables */

    public function itemStore(Request $r, string $section, string $group)
    {
        $def = $this->definition($section);
        $g   = $def['groups'][$group] ?? abort(404);
        $path = "$section.$group";

        if (isset($g['max']) && HomeItem::where('section', $path)->count() >= $g['max']) {
            return back()->withErrors("Is group me maximum {$g['max']} items hi allowed hain.");
        }

        $r->validate($this->itemRules($g['fields']));

        $item = new HomeItem([
            'section'    => $path,
            'sort_order' => (int) HomeItem::where('section', $path)->max('sort_order') + 1,
            'is_active'  => true,
        ]);
        $this->fillItem($r, $g['fields'], $item);
        $item->save();

        HomeCms::flush();
        return back()->with('ok', $g['label'] . ' added.');
    }

    /** Gallery jaisi groups me ek saath bahut saari images upload. */
    public function itemBulk(Request $r, string $section, string $group)
    {
        $def = $this->definition($section);
        $g   = $def['groups'][$group] ?? abort(404);
        abort_if(empty($g['bulk']), 404);

        $r->validate([
            'images'   => 'required|array|max:50',
            'images.*' => 'file|mimes:' . self::IMG_MIMES . '|max:5120',
            'category' => 'nullable|string|max:100',
        ]);

        $path = "$section.$group";
        $next = (int) HomeItem::where('section', $path)->max('sort_order');
        $n = 0;

        foreach ($r->file('images') as $file) {
            $item = new HomeItem(['section' => $path, 'sort_order' => ++$next, 'is_active' => true]);
            $item->setField($g['bulk'], $this->upload($file));
            if (isset($g['fields']['category'])) {
                $item->setField('category', $r->input('category'));
            }
            $item->save();
            $n++;
        }

        HomeCms::flush();
        return back()->with('ok', "$n images upload ho gayi.");
    }

    public function itemUpdate(Request $r, int $id)
    {
        $item = HomeItem::findOrFail($id);
        $g = $this->groupOf($item);

        $r->validate($this->itemRules($g['fields']) + ['sort_order' => 'nullable|integer|min:0|max:9999']);

        $this->fillItem($r, $g['fields'], $item);
        $item->sort_order = (int) $r->input('sort_order', $item->sort_order);
        $item->is_active  = $r->boolean('is_active');
        $item->save();

        HomeCms::flush();
        return back()->with('ok', $g['label'] . ' updated.');
    }

    public function itemDelete(int $id)
    {
        $item = HomeItem::findOrFail($id);
        $g = $this->groupOf($item);

        foreach ($g['fields'] as $col => $f) {
            if (in_array($f['type'], ['image', 'video'])) {
                $this->deleteFile($item->field($col));
            }
        }
        $item->delete();

        HomeCms::flush();
        return back()->with('ok', $g['label'] . ' deleted.');
    }

    /* ---------------------------------------------------------- helpers */

    private function definition(string $section): array
    {
        $def = config("home_cms.sections.$section");
        abort_if(!$def, 404);
        return $def;
    }

    private function pageOf(string $section): string
    {
        foreach (config('home_cms.pages') as $key => $p) {
            if (in_array($section, $p['sections'], true)) {
                return $key;
            }
        }
        return 'home';
    }

    private function groupOf(HomeItem $item): array
    {
        [$section, $group] = array_pad(explode('.', $item->section, 2), 2, '');
        $g = config("home_cms.sections.$section.groups.$group");
        abort_if(!$g, 404);
        return $g;
    }

    private function rule(string $type): string
    {
        return match ($type) {
            'image'    => 'nullable|file|mimes:' . self::IMG_MIMES . '|max:5120',
            'video'    => 'nullable|file|mimes:mp4,webm|max:51200',
            'richhtml' => 'nullable|string|max:30000',
            'textarea', 'html' => 'nullable|string|max:5000',
            default    => 'nullable|string|max:500',
        };
    }

    private function itemRules(array $fields): array
    {
        $rules = [];
        foreach ($fields as $col => $f) {
            $rules[$col] = $this->rule($f['type']);
        }
        return $rules;
    }

    private function fillItem(Request $r, array $fields, HomeItem $item): void
    {
        foreach ($fields as $col => $f) {
            if (in_array($f['type'], ['image', 'video'])) {
                if ($r->hasFile($col)) {
                    $item->setField($col, $this->upload($r->file($col), $item->field($col)));
                }
                continue;
            }
            $item->setField($col, $this->clean($r->input($col), $f['type']));
        }
    }

    private function clean($value, string $type)
    {
        if ($value === null) {
            return null;
        }
        if ($type === 'richhtml') {
            return strip_tags((string) $value, self::RICH_TAGS);
        }
        return $type === 'html' ? strip_tags((string) $value, self::HTML_TAGS) : $value;
    }

    private function upload(UploadedFile $file, ?string $old = null): string
    {
        $dir = public_path(self::UPLOAD_DIR);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $name = Str::random(10) . '-' . time() . '.' . strtolower($file->getClientOriginalExtension());
        $file->move($dir, $name);

        $this->deleteFile($old);
        return '/' . self::UPLOAD_DIR . '/' . $name;
    }

    /** Sirf admin ki uploaded files delete hoti hain, /assets ki original files nahi. */
    private function deleteFile(?string $path): void
    {
        if ($path && str_starts_with($path, '/' . self::UPLOAD_DIR . '/')) {
            $full = public_path(ltrim($path, '/'));
            if (is_file($full)) {
                @unlink($full);
            }
        }
    }
}
