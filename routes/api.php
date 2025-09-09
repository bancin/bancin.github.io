<?php

/**
 * API Routes
 * 
 * Routes untuk API endpoints yang digunakan untuk
 * integrasi dengan aplikasi lain atau AJAX requests.
 * 
 * @package Education CMS
 */

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

/*
|--------------------------------------------------------------------------
| Public API Routes
|--------------------------------------------------------------------------
|
| API endpoints yang bisa diakses tanpa autentikasi.
| Berguna untuk integrasi dengan aplikasi lain.
|
*/

// Articles API
Route::prefix('articles')->group(function () {
    // Get all published articles
    Route::get('/', function (Request $request) {
        $articles = Article::published()
            ->with(['user:id,name,username', 'category:id,name,slug'])
            ->when($request->category, function ($query, $category) {
                return $query->whereHas('category', function ($q) use ($category) {
                    $q->where('slug', $category);
                });
            })
            ->when($request->search, function ($query, $search) {
                return $query->search($search);
            })
            ->when($request->tag, function ($query, $tag) {
                return $query->withTag($tag);
            })
            ->orderBy('published_at', 'desc')
            ->paginate($request->get('per_page', 15));

        return response()->json($articles);
    });

    // Get single article by slug
    Route::get('/{slug}', function (string $slug) {
        $article = Article::published()
            ->with(['user:id,name,username,avatar', 'category:id,name,slug'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Increment views
        $article->incrementViews();

        return response()->json($article);
    });

    // Get popular articles
    Route::get('/popular/{limit?}', function (int $limit = 10) {
        $articles = Article::published()
            ->with(['user:id,name,username', 'category:id,name,slug'])
            ->orderBy('views_count', 'desc')
            ->limit(min($limit, 50)) // Max 50 articles
            ->get();

        return response()->json($articles);
    });

    // Get recent articles
    Route::get('/recent/{limit?}', function (int $limit = 10) {
        $articles = Article::published()
            ->with(['user:id,name,username', 'category:id,name,slug'])
            ->orderBy('published_at', 'desc')
            ->limit(min($limit, 50)) // Max 50 articles
            ->get();

        return response()->json($articles);
    });

    // Get featured articles
    Route::get('/featured/{limit?}', function (int $limit = 5) {
        $articles = Article::published()
            ->featured()
            ->with(['user:id,name,username', 'category:id,name,slug'])
            ->orderBy('published_at', 'desc')
            ->limit(min($limit, 20)) // Max 20 articles
            ->get();

        return response()->json($articles);
    });
});

// Categories API
Route::prefix('categories')->group(function () {
    // Get all active categories
    Route::get('/', function () {
        $categories = Category::active()
            ->withCount('publishedArticles')
            ->ordered()
            ->get();

        return response()->json($categories);
    });

    // Get single category by slug
    Route::get('/{slug}', function (string $slug) {
        $category = Category::active()
            ->withCount('publishedArticles')
            ->where('slug', $slug)
            ->firstOrFail();

        return response()->json($category);
    });

    // Get category with articles
    Route::get('/{slug}/articles', function (string $slug, Request $request) {
        $category = Category::active()
            ->where('slug', $slug)
            ->firstOrFail();

        $articles = Article::published()
            ->with(['user:id,name,username', 'category:id,name,slug'])
            ->where('category_id', $category->id)
            ->orderBy('published_at', 'desc')
            ->paginate($request->get('per_page', 15));

        return response()->json([
            'category' => $category,
            'articles' => $articles,
        ]);
    });

    // Get popular categories
    Route::get('/popular/{limit?}', function (int $limit = 10) {
        $categories = Category::active()
            ->withCount('publishedArticles')
            ->having('published_articles_count', '>', 0)
            ->orderBy('views_count', 'desc')
            ->limit(min($limit, 30)) // Max 30 categories
            ->get();

        return response()->json($categories);
    });
});

// Search API
Route::get('/search', function (Request $request) {
    $request->validate([
        'q' => 'required|string|min:2|max:100',
        'type' => 'in:articles,categories,all',
        'per_page' => 'integer|min:1|max:50',
    ]);

    $query = $request->get('q');
    $type = $request->get('type', 'all');
    $perPage = $request->get('per_page', 15);

    $results = [];

    if ($type === 'articles' || $type === 'all') {
        $articles = Article::published()
            ->with(['user:id,name,username', 'category:id,name,slug'])
            ->search($query)
            ->orderBy('views_count', 'desc')
            ->limit($type === 'all' ? 10 : $perPage)
            ->get();

        $results['articles'] = $articles;
    }

    if ($type === 'categories' || $type === 'all') {
        $categories = Category::active()
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })
            ->withCount('publishedArticles')
            ->having('published_articles_count', '>', 0)
            ->limit($type === 'all' ? 5 : $perPage)
            ->get();

        $results['categories'] = $categories;
    }

    return response()->json([
        'query' => $query,
        'results' => $results,
    ]);
});

// Statistics API
Route::get('/stats', function () {
    $stats = [
        'total_articles' => Article::published()->count(),
        'total_categories' => Category::active()->count(),
        'total_views' => Article::published()->sum('views_count'),
        'total_authors' => User::has('publishedArticles')->count(),
    ];

    return response()->json($stats);
});

// Tags API
Route::get('/tags', function (Request $request) {
    $limit = min($request->get('limit', 20), 50);
    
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
    $tags = array_slice($tags, 0, $limit, true);

    return response()->json($tags);
});

/*
|--------------------------------------------------------------------------
| Protected API Routes
|--------------------------------------------------------------------------
|
| API endpoints yang memerlukan autentikasi.
|
*/

Route::middleware('auth:sanctum')->group(function () {
    // User's articles
    Route::get('/my/articles', function (Request $request) {
        $articles = $request->user()
            ->articles()
            ->with(['category:id,name,slug'])
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 15));

        return response()->json($articles);
    });

    // Create article (basic endpoint)
    Route::post('/articles', function (Request $request) {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'excerpt' => 'nullable|string|max:500',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
        ]);

        $article = $request->user()->articles()->create([
            'title' => $request->title,
            'content' => $request->content,
            'category_id' => $request->category_id,
            'excerpt' => $request->excerpt,
            'tags' => $request->tags,
            'status' => 'draft', // Default to draft
        ]);

        // Calculate reading time
        $article->calculateReadingTime();

        return response()->json($article, 201);
    });
});

