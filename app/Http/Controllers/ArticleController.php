<?php

/**
 * Article Controller
 * 
 * Controller untuk menampilkan artikel di frontend.
 * Menangani listing artikel, detail artikel, pencarian, dan filter.
 * 
 * @package Education CMS
 */

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    /**
     * Display a listing of articles
     * 
     * Menampilkan daftar artikel dengan pagination, filter, dan pencarian.
     */
    public function index(Request $request): View
    {
        $query = Article::published()->with(['user', 'category']);

        // Filter berdasarkan kategori
        if ($request->filled('category')) {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        // Filter berdasarkan tag
        if ($request->filled('tag')) {
            $query->withTag($request->tag);
        }

        // Filter berdasarkan difficulty level
        if ($request->filled('level')) {
            $query->where('difficulty_level', $request->level);
        }

        // Pencarian
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Sorting
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'popular':
                $query->orderBy('views_count', 'desc');
                break;
            case 'oldest':
                $query->orderBy('published_at', 'asc');
                break;
            case 'title':
                $query->orderBy('title', 'asc');
                break;
            case 'latest':
            default:
                $query->orderBy('published_at', 'desc');
                break;
        }

        // Pagination
        $articles = $query->paginate(config('cms.content.articles_per_page', 12))
            ->withQueryString();

        // Data untuk filter
        $categories = Category::active()
            ->withCount('publishedArticles')
            ->having('published_articles_count', '>', 0)
            ->ordered()
            ->get();

        $popularTags = $this->getPopularTags();

        // SEO data
        $seoData = [
            'title' => 'Artikel - ' . config('cms.site.name'),
            'description' => 'Kumpulan artikel pendidikan, tutorial, dan tips belajar terbaru untuk mendukung perjalanan pendidikan Anda.',
            'keywords' => 'artikel, tutorial, pendidikan, belajar, tips',
            'url' => route('articles.index'),
        ];

        // Jika ada filter, update SEO data
        if ($request->filled('category') && isset($category)) {
            $seoData['title'] = "Artikel {$category->name} - " . config('cms.site.name');
            $seoData['description'] = "Kumpulan artikel tentang {$category->name}. {$category->description}";
        }

        if ($request->filled('search')) {
            $seoData['title'] = "Pencarian: {$request->search} - " . config('cms.site.name');
            $seoData['description'] = "Hasil pencarian artikel untuk kata kunci: {$request->search}";
        }

        return view('articles.index', compact(
            'articles',
            'categories',
            'popularTags',
            'seoData'
        ));
    }

    /**
     * Display the specified article
     * 
     * Menampilkan detail artikel dengan artikel terkait dan navigasi.
     */
    public function show(string $slug): View
    {
        $article = Article::published()
            ->with(['user', 'category'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Increment views count
        $article->incrementViews();

        // Artikel terkait
        $relatedArticles = $article->getRelatedArticles(4);

        // Artikel sebelumnya dan selanjutnya
        $previousArticle = Article::published()
            ->where('published_at', '<', $article->published_at)
            ->orderBy('published_at', 'desc')
            ->first();

        $nextArticle = Article::published()
            ->where('published_at', '>', $article->published_at)
            ->orderBy('published_at', 'asc')
            ->first();

        // Breadcrumb
        $breadcrumb = $article->getBreadcrumb();

        // SEO data
        $seoData = [
            'title' => $article->meta_title ?: $article->title . ' - ' . config('cms.site.name'),
            'description' => $article->meta_description ?: $article->excerpt_text,
            'keywords' => $article->meta_keywords ?: implode(',', $article->tags ?: []),
            'image' => $article->og_image ? asset('storage/' . $article->og_image) : $article->featured_image_url,
            'url' => $article->url,
            'type' => 'article',
            'published_time' => $article->published_at->toISOString(),
            'modified_time' => $article->updated_at->toISOString(),
            'author' => $article->user->display_name,
            'section' => $article->category->name,
        ];

        return view('articles.show', compact(
            'article',
            'relatedArticles',
            'previousArticle',
            'nextArticle',
            'breadcrumb',
            'seoData'
        ));
    }

    /**
     * Display articles by category
     */
    public function byCategory(string $slug): View
    {
        $category = Category::active()
            ->where('slug', $slug)
            ->firstOrFail();

        $articles = Article::published()
            ->with(['user', 'category'])
            ->where('category_id', $category->id)
            ->orderBy('published_at', 'desc')
            ->paginate(config('cms.content.articles_per_page', 12));

        // Update category views
        $category->increment('views_count');

        // Kategori terkait (sibling categories)
        $relatedCategories = Category::active()
            ->where('parent_id', $category->parent_id)
            ->where('id', '!=', $category->id)
            ->withCount('publishedArticles')
            ->having('published_articles_count', '>', 0)
            ->limit(6)
            ->get();

        // Breadcrumb
        $breadcrumb = [
            ['name' => 'Beranda', 'url' => route('home')],
            ['name' => 'Artikel', 'url' => route('articles.index')],
        ];
        $breadcrumb = array_merge($breadcrumb, $category->getBreadcrumb());

        // SEO data
        $seoData = [
            'title' => $category->meta_title ?: "Artikel {$category->name} - " . config('cms.site.name'),
            'description' => $category->meta_description ?: "Kumpulan artikel tentang {$category->name}. {$category->description}",
            'keywords' => $category->meta_keywords ?: $category->name,
            'image' => $category->image_url,
            'url' => $category->url,
        ];

        return view('articles.category', compact(
            'category',
            'articles',
            'relatedCategories',
            'breadcrumb',
            'seoData'
        ));
    }

    /**
     * Display articles by tag
     */
    public function byTag(string $tag): View
    {
        $articles = Article::published()
            ->with(['user', 'category'])
            ->withTag($tag)
            ->orderBy('published_at', 'desc')
            ->paginate(config('cms.content.articles_per_page', 12));

        // Related tags
        $relatedTags = $this->getRelatedTags($tag);

        // SEO data
        $seoData = [
            'title' => "Tag: {$tag} - " . config('cms.site.name'),
            'description' => "Artikel dengan tag {$tag}. Temukan konten menarik seputar topik ini.",
            'keywords' => $tag,
            'url' => route('articles.tag', $tag),
        ];

        return view('articles.tag', compact(
            'tag',
            'articles',
            'relatedTags',
            'seoData'
        ));
    }

    /**
     * Search articles
     */
    public function search(Request $request): View
    {
        $request->validate([
            'q' => 'required|string|min:2|max:100',
        ], [
            'q.required' => 'Kata kunci pencarian wajib diisi.',
            'q.min' => 'Kata kunci minimal 2 karakter.',
            'q.max' => 'Kata kunci maksimal 100 karakter.',
        ]);

        $query = $request->get('q');
        
        $articles = Article::published()
            ->with(['user', 'category'])
            ->search($query)
            ->orderBy('views_count', 'desc') // Prioritas artikel populer
            ->orderBy('published_at', 'desc')
            ->paginate(config('cms.content.articles_per_page', 12))
            ->withQueryString();

        // Saran pencarian (artikel populer jika tidak ada hasil)
        $suggestions = [];
        if ($articles->isEmpty()) {
            $suggestions = Article::published()
                ->with(['user', 'category'])
                ->popular()
                ->limit(6)
                ->get();
        }

        // SEO data
        $seoData = [
            'title' => "Pencarian: {$query} - " . config('cms.site.name'),
            'description' => "Hasil pencarian artikel untuk kata kunci: {$query}",
            'keywords' => $query,
            'url' => route('articles.search', ['q' => $query]),
        ];

        return view('articles.search', compact(
            'query',
            'articles',
            'suggestions',
            'seoData'
        ));
    }

    /**
     * Get popular tags
     */
    private function getPopularTags(int $limit = 20): array
    {
        return cache()->remember('popular_tags', 3600, function () use ($limit) {
            $tags = [];
            
            Article::published()
                ->whereNotNull('tags')
                ->select('tags')
                ->chunk(100, function ($articles) use (&$tags) {
                    foreach ($articles as $article) {
                        if ($article->tags) {
                            foreach ($article->tags as $tag) {
                                $tags[$tag] = ($tags[$tag] ?? 0) + 1;
                            }
                        }
                    }
                });

            arsort($tags);
            return array_slice($tags, 0, $limit, true);
        });
    }

    /**
     * Get related tags
     */
    private function getRelatedTags(string $currentTag, int $limit = 10): array
    {
        $tags = [];
        
        // Ambil artikel yang memiliki tag yang sama
        $articles = Article::published()
            ->withTag($currentTag)
            ->whereNotNull('tags')
            ->select('tags')
            ->get();

        foreach ($articles as $article) {
            if ($article->tags) {
                foreach ($article->tags as $tag) {
                    if ($tag !== $currentTag) {
                        $tags[$tag] = ($tags[$tag] ?? 0) + 1;
                    }
                }
            }
        }

        arsort($tags);
        return array_slice($tags, 0, $limit, true);
    }
}

