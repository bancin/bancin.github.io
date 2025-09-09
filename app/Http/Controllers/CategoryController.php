<?php

/**
 * Category Controller
 * 
 * Controller untuk menampilkan kategori di frontend.
 * Menangani listing kategori dan navigasi kategori.
 * 
 * @package Education CMS
 */

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories
     * 
     * Menampilkan daftar semua kategori dengan statistik artikel.
     */
    public function index(): View
    {
        // Kategori utama (parent categories)
        $parentCategories = Category::active()
            ->parents()
            ->withCount('publishedArticles')
            ->with(['children' => function ($query) {
                $query->active()
                    ->withCount('publishedArticles')
                    ->having('published_articles_count', '>', 0)
                    ->ordered();
            }])
            ->having('published_articles_count', '>', 0)
            ->ordered()
            ->get();

        // Kategori featured
        $featuredCategories = Category::active()
            ->featured()
            ->withCount('publishedArticles')
            ->having('published_articles_count', '>', 0)
            ->ordered()
            ->limit(6)
            ->get();

        // Statistik kategori
        $stats = [
            'total_categories' => Category::active()->count(),
            'total_articles' => Article::published()->count(),
            'categories_with_articles' => Category::active()->has('publishedArticles')->count(),
        ];

        // SEO data
        $seoData = [
            'title' => 'Kategori - ' . config('cms.site.name'),
            'description' => 'Jelajahi berbagai kategori artikel pendidikan kami. Temukan topik yang sesuai dengan minat belajar Anda.',
            'keywords' => 'kategori, topik, pendidikan, pembelajaran, tutorial',
            'url' => route('categories.index'),
        ];

        return view('categories.index', compact(
            'parentCategories',
            'featuredCategories',
            'stats',
            'seoData'
        ));
    }

    /**
     * Display the specified category
     * 
     * Menampilkan detail kategori dengan artikel-artikel di dalamnya.
     */
    public function show(string $slug): View
    {
        $category = Category::active()
            ->where('slug', $slug)
            ->withCount('publishedArticles')
            ->firstOrFail();

        // Artikel dalam kategori ini
        $articles = Article::published()
            ->with(['user', 'category'])
            ->where('category_id', $category->id)
            ->orderBy('is_featured', 'desc')
            ->orderBy('published_at', 'desc')
            ->paginate(config('cms.content.articles_per_page', 12));

        // Artikel featured dalam kategori ini
        $featuredArticles = Article::published()
            ->with(['user', 'category'])
            ->where('category_id', $category->id)
            ->featured()
            ->orderBy('published_at', 'desc')
            ->limit(3)
            ->get();

        // Artikel populer dalam kategori ini
        $popularArticles = $category->getPopularArticles(5);

        // Sub-kategori jika ada
        $subCategories = $category->children()
            ->active()
            ->withCount('publishedArticles')
            ->having('published_articles_count', '>', 0)
            ->ordered()
            ->get();

        // Kategori terkait (sibling categories)
        $relatedCategories = Category::active()
            ->where('parent_id', $category->parent_id)
            ->where('id', '!=', $category->id)
            ->withCount('publishedArticles')
            ->having('published_articles_count', '>', 0)
            ->ordered()
            ->limit(6)
            ->get();

        // Update views count
        $category->increment('views_count');

        // Breadcrumb
        $breadcrumb = [
            ['name' => 'Beranda', 'url' => route('home')],
            ['name' => 'Kategori', 'url' => route('categories.index')],
        ];
        $breadcrumb = array_merge($breadcrumb, $category->getBreadcrumb());

        // Statistik kategori
        $categoryStats = $category->getStats();

        // SEO data
        $seoData = [
            'title' => $category->meta_title ?: $category->name . ' - ' . config('cms.site.name'),
            'description' => $category->meta_description ?: ($category->description ?: "Artikel dan tutorial tentang {$category->name}. Pelajari topik ini dengan panduan lengkap dari ahlinya."),
            'keywords' => $category->meta_keywords ?: $category->name,
            'image' => $category->image_url,
            'url' => $category->url,
        ];

        return view('categories.show', compact(
            'category',
            'articles',
            'featuredArticles',
            'popularArticles',
            'subCategories',
            'relatedCategories',
            'breadcrumb',
            'categoryStats',
            'seoData'
        ));
    }

    /**
     * Get category hierarchy as JSON (for AJAX requests)
     */
    public function hierarchy(): \Illuminate\Http\JsonResponse
    {
        $categories = Category::active()
            ->with(['children' => function ($query) {
                $query->active()->ordered();
            }])
            ->parents()
            ->ordered()
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'url' => $category->url,
                    'color' => $category->color,
                    'icon' => $category->icon,
                    'articles_count' => $category->published_articles_count,
                    'children' => $category->children->map(function ($child) {
                        return [
                            'id' => $child->id,
                            'name' => $child->name,
                            'slug' => $child->slug,
                            'url' => $child->url,
                            'articles_count' => $child->published_articles_count,
                        ];
                    }),
                ];
            });

        return response()->json($categories);
    }

    /**
     * Get popular categories (for widgets/sidebar)
     */
    public function popular(int $limit = 10): \Illuminate\Http\JsonResponse
    {
        $categories = Category::active()
            ->withCount('publishedArticles')
            ->having('published_articles_count', '>', 0)
            ->orderBy('views_count', 'desc')
            ->orderBy('published_articles_count', 'desc')
            ->limit($limit)
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'url' => $category->url,
                    'color' => $category->color,
                    'icon' => $category->icon,
                    'articles_count' => $category->published_articles_count,
                    'views_count' => $category->views_count,
                ];
            });

        return response()->json($categories);
    }

    /**
     * Search categories
     */
    public function search(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'q' => 'required|string|min:2|max:50',
        ]);

        $query = $request->get('q');
        
        $categories = Category::active()
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })
            ->withCount('publishedArticles')
            ->having('published_articles_count', '>', 0)
            ->ordered()
            ->limit(10)
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'url' => $category->url,
                    'color' => $category->color,
                    'icon' => $category->icon,
                    'description' => $category->description,
                    'articles_count' => $category->published_articles_count,
                ];
            });

        return response()->json([
            'query' => $query,
            'results' => $categories,
            'total' => $categories->count(),
        ]);
    }
}

