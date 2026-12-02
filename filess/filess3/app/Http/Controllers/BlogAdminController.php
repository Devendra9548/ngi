<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogSeo;
use App\Models\category_blog_seo;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

/**
 * Blogs + Blog Categories admin (purane backendController ke blog functions ki jagah).
 * Auth: routes par 'admincms' middleware (pswd cookie) laga hai.
 */
class BlogAdminController extends Controller
{
    private const IMG_RULE = 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120';

    /* =================================================================
     |  BLOGS
     * ================================================================= */

    public function index(Request $r)
    {
        $search = trim((string) $r->query('search', ''));

        $blogs = Blog::with('blogCategory')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%$search%")
                      ->orWhere('shortdesc', 'like', "%$search%")
                      ->orWhereHas('blogCategory', fn ($c) => $c->where('bcname', 'like', "%$search%"));
                });
            })
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.blogs.all-blogs', compact('blogs', 'search'));
    }

    public function create()
    {
        return view('admin.blogs.add-blog', [
            'categories' => BlogCategory::orderBy('bcname')->get(),
        ]);
    }

    public function store(Request $r)
    {
        $data = $this->validateBlog($r);

        $blog = new Blog();
        $this->fillBlog($blog, $data);
        $blog->slug = $this->uniqueBlogSlug($data['slug'] ?? null, $data['title']);
        $blog->file = $r->hasFile('file') ? $this->saveImage($r->file('file')) : '';
        $blog->save();

        return redirect()->route('all-blogs')->with('ok', 'Blog "' . $blog->title . '" create ho gaya.');
    }

    public function edit(int $id)
    {
        return view('admin.blogs.edit-blog', [
            'blog'       => Blog::findOrFail($id),
            'categories' => BlogCategory::orderBy('bcname')->get(),
        ]);
    }

    public function update(Request $r)
    {
        $blog = Blog::findOrFail($r->input('id'));
        $data = $this->validateBlog($r);

        $this->fillBlog($blog, $data);

        // slug sirf tab badlo jab admin ne naya diya ho (purane links na tootein)
        if (!empty($data['slug']) && $data['slug'] !== $blog->slug) {
            $blog->slug = $this->uniqueBlogSlug($data['slug'], $data['title'], $blog->id);
        } elseif (empty($blog->slug)) {
            $blog->slug = $this->uniqueBlogSlug(null, $data['title'], $blog->id);
        }

        $oldFile = $blog->file;
        if ($r->hasFile('file')) {
            $blog->file = $this->saveImage($r->file('file'));
        }
        $blog->save();

        if ($r->hasFile('file')) {
            $this->deleteImageIfUnused($oldFile);
        }

        return redirect()->route('all-blogs')->with('ok', 'Blog update ho gaya.');
    }

    public function destroy(int $id)
    {
        $blog = Blog::findOrFail($id);
        $file = $blog->file;

        BlogSeo::where('blogid', $id)->delete();
        $blog->delete();
        $this->deleteImageIfUnused($file);

        return redirect()->route('all-blogs')->with('ok', 'Blog delete ho gaya.');
    }

    /* =================================================================
     |  CATEGORIES
     * ================================================================= */

    public function categories()
    {
        $cats = BlogCategory::orderBy('bcname')->get();

        return view('admin.blogs-categories.all-categories', [
            'cats'   => $cats,
            'names'  => $cats->pluck('bcname', 'id'),
            'counts' => Blog::selectRaw('category, count(*) as c')->whereNotNull('category')->groupBy('category')->pluck('c', 'category'),
        ]);
    }

    public function createCategory()
    {
        return view('admin.blogs-categories.add-category', [
            'parents' => BlogCategory::orderBy('bcname')->get(),
        ]);
    }

    public function storeCategory(Request $r)
    {
        $data = $this->validateCategory($r);

        $cat = new BlogCategory();
        $cat->bcname = $data['bcname'];
        $cat->bcdescription = (string) ($data['bcdescription'] ?? '');
        $cat->bccategory = $data['bccategory'] ?? null;
        $cat->bcslug = $this->uniqueCategorySlug($data['bcslug'] ?? null, $data['bcname']);
        $cat->bcfile = $r->hasFile('bcfile') ? $this->saveImage($r->file('bcfile'), false) : '';
        $cat->save();

        // SEO row (SEO modal isi se kaam karta hai)
        try {
            category_blog_seo::create(['canonical' => $cat->bcslug, 'file' => $cat->bcfile, 'blogid' => $cat->id]);
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()->route('all-blogs-categories')->with('ok', 'Category "' . $cat->bcname . '" create ho gayi.');
    }

    public function editCategory(int $id)
    {
        return view('admin.blogs-categories.edit-blog-categories', [
            'cat'     => BlogCategory::findOrFail($id),
            'parents' => BlogCategory::where('id', '!=', $id)->orderBy('bcname')->get(),
        ]);
    }

    public function updateCategory(Request $r)
    {
        $cat  = BlogCategory::findOrFail($r->input('id'));
        $data = $this->validateCategory($r);

        if (!empty($data['bccategory']) && (int) $data['bccategory'] === (int) $cat->id) {
            return back()->withInput()->withErrors('Category apni hi parent nahi ban sakti.');
        }

        $oldFile = $cat->bcfile;
        $cat->bcname = $data['bcname'];
        $cat->bcdescription = (string) ($data['bcdescription'] ?? '');
        $cat->bccategory = $data['bccategory'] ?? null;
        if (!empty($data['bcslug']) && $data['bcslug'] !== $cat->bcslug) {
            $cat->bcslug = $this->uniqueCategorySlug($data['bcslug'], $data['bcname'], $cat->id);
        }
        if ($r->hasFile('bcfile')) {
            $cat->bcfile = $this->saveImage($r->file('bcfile'), false);
        }
        $cat->save();

        if ($r->hasFile('bcfile')) {
            $this->deleteImageIfUnused($oldFile);
        }

        if ($seo = $this->categorySeo($cat->id)) {
            $seo->update(['canonical' => $cat->bcslug, 'file' => $cat->bcfile]);
        }

        return redirect()->route('all-blogs-categories')->with('ok', 'Category update ho gayi.');
    }

    public function destroyCategory(int $id)
    {
        $cat = BlogCategory::findOrFail($id);

        if (Blog::where('category', $id)->exists()) {
            return back()->withErrors('Is category me blogs hain. Pehle un blogs ki category badlo ya blogs delete karo.');
        }
        if (BlogCategory::where('bccategory', $id)->exists()) {
            return back()->withErrors('Is category ki sub-categories hain. Pehle unhe hatao.');
        }

        $file = $cat->bcfile;
        if ($seo = $this->categorySeo($id)) {
            $seo->delete();
        }
        $cat->delete();
        $this->deleteImageIfUnused($file);

        return redirect()->route('all-blogs-categories')->with('ok', 'Category delete ho gayi.');
    }

    /* =================================================================
     |  helpers
     * ================================================================= */

    private function validateBlog(Request $r): array
    {
        return $r->validate([
            'title'       => 'required|string|max:255',
            'slug'        => 'nullable|string|max:255',
            'shortdesc'   => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'category'    => 'nullable|integer|exists:blogs_categories,id',
            'file'        => self::IMG_RULE,
        ], [
            'title.required' => 'Blog ka title zaroori hai.',
            'file.mimes'     => 'Image sirf jpg, png ya webp honi chahiye.',
            'file.max'       => 'Image 5 MB se badi hai.',
        ]);
    }

    private function validateCategory(Request $r): array
    {
        return $r->validate([
            'bcname'        => 'required|string|max:255',
            'bcslug'        => 'nullable|string|max:255',
            'bcdescription' => 'nullable|string',
            'bccategory'    => 'nullable|integer|exists:blogs_categories,id',
            'bcfile'        => self::IMG_RULE,
        ], [
            'bcname.required' => 'Category ka naam zaroori hai.',
            'bcfile.mimes'    => 'Image sirf jpg, png ya webp honi chahiye.',
        ]);
    }

    private function fillBlog(Blog $blog, array $data): void
    {
        $blog->title       = $data['title'];
        $blog->shortdesc   = $data['shortdesc'] ?? null;
        $blog->description = $data['description'] ?? null;
        $blog->category    = $data['category'] ?? null;
    }

    private function uniqueBlogSlug(?string $wanted, string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug((string) $wanted) ?: Str::slug($title) ?: 'blog-' . time();
        $slug = $base;
        $i = 2;
        while (Blog::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    private function uniqueCategorySlug(?string $wanted, string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug((string) $wanted) ?: Str::slug($name) ?: 'category-' . time();
        $slug = $base;
        $i = 2;
        while (BlogCategory::where('bcslug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    private function categorySeo(int $categoryId)
    {
        return category_blog_seo::where('blogid', $categoryId)->first() ?: category_blog_seo::find($categoryId);
    }

    /** Original /blogs me, aur (blog images ke liye) thumbnails. Folder na ho to bana deta hai. */
    private function saveImage(UploadedFile $file, bool $thumbs = true): string
    {
        $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: Str::random(6);
        $name = date('Y-m-d') . '-' . time() . '-' . $base . '.' . strtolower($file->getClientOriginalExtension());

        File::ensureDirectoryExists(public_path('blogs'));
        $file->move(public_path('blogs'), $name);

        if ($thumbs) {
            foreach (['blogs-thumb' => [244, 300], 'recent-blogs-thumb' => [100, 123]] as $dir => [$w, $h]) {
                try {
                    File::ensureDirectoryExists(public_path($dir));
                    Image::make(public_path('blogs/' . $name))->fit($w, $h)->save(public_path($dir . '/' . $name));
                } catch (\Throwable $e) {
                    report($e); // thumbnail fail hone par upload na ruke
                }
            }
        }

        return $name;
    }

    /** File tabhi delete hoti hai jab koi aur blog/category use na kar rahi ho. */
    private function deleteImageIfUnused(?string $file): void
    {
        if (!$file) {
            return;
        }
        if (Blog::where('file', $file)->exists() || BlogCategory::where('bcfile', $file)->exists()) {
            return;
        }
        foreach (['blogs', 'blogs-thumb', 'recent-blogs-thumb'] as $dir) {
            $path = public_path($dir . '/' . $file);
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }
}
