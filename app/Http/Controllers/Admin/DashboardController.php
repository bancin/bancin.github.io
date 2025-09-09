<?php

/**
 * Admin Dashboard Controller
 * 
 * Controller untuk dashboard admin yang menampilkan
 * statistik, grafik, dan overview sistem CMS.
 * 
 * @package Education CMS
 */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard
     * 
     * Menampilkan dashboard admin dengan statistik lengkap,
     * grafik, dan informasi sistem.
     */
    public function index(): View
    {
        // Statistik utama
        $stats = [
            'total_articles' => Article::count(),
            'published_articles' => Article::where('status', 'published')->count(),
            'draft_articles' => Article::where('status', 'draft')->count(),
            'total_categories' => Category::count(),
            'active_categories' => Category::where('is_active', true)->count(),
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'total_views' => Article::sum('views_count'),
        ];

        // Artikel terbaru
        $recentArticles = Article::with(['user', 'category'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Artikel populer
        $popularArticles = Article::published()
            ->with(['user', 'category'])
            ->orderBy('views_count', 'desc')
            ->limit(10)
            ->get();

        // User terbaru
        $recentUsers = User::orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Statistik artikel per bulan (6 bulan terakhir)
        $monthlyStats = $this->getMonthlyArticleStats();

        // Statistik artikel per kategori
        $categoryStats = Category::withCount(['articles', 'publishedArticles'])
            ->orderBy('published_articles_count', 'desc')
            ->limit(10)
            ->get();

        // Statistik views per hari (7 hari terakhir)
        $dailyViews = $this->getDailyViewsStats();

        // Top authors
        $topAuthors = User::withCount(['articles', 'publishedArticles'])
            ->having('published_articles_count', '>', 0)
            ->orderBy('published_articles_count', 'desc')
            ->limit(10)
            ->get();

        // System info
        $systemInfo = [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
            'database_type' => config('database.default'),
            'cache_driver' => config('cache.default'),
            'queue_driver' => config('queue.default'),
        ];

        // Recent activities (bisa dikembangkan dengan activity log)
        $recentActivities = $this->getRecentActivities();

        return view('admin.dashboard', compact(
            'stats',
            'recentArticles',
            'popularArticles',
            'recentUsers',
            'monthlyStats',
            'categoryStats',
            'dailyViews',
            'topAuthors',
            'systemInfo',
            'recentActivities'
        ));
    }

    /**
     * Get monthly article statistics
     */
    private function getMonthlyArticleStats(): array
    {
        $stats = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthKey = $date->format('Y-m');
            
            $stats[] = [
                'month' => $date->format('M Y'),
                'total' => Article::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count(),
                'published' => Article::where('status', 'published')
                    ->whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count(),
            ];
        }
        
        return $stats;
    }

    /**
     * Get daily views statistics
     */
    private function getDailyViewsStats(): array
    {
        // Ini adalah simulasi data views harian
        // Dalam implementasi nyata, Anda perlu tracking views per hari
        $stats = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            
            // Simulasi data - dalam implementasi nyata, ambil dari tabel views/analytics
            $views = rand(100, 1000);
            
            $stats[] = [
                'date' => $date->format('M d'),
                'views' => $views,
            ];
        }
        
        return $stats;
    }

    /**
     * Get recent activities
     */
    private function getRecentActivities(): array
    {
        $activities = [];
        
        // Recent articles
        $recentArticles = Article::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        foreach ($recentArticles as $article) {
            $activities[] = [
                'type' => 'article_created',
                'message' => "{$article->user->name} membuat artikel \"{$article->title}\"",
                'time' => $article->created_at,
                'icon' => 'document-text',
                'color' => 'blue',
            ];
        }
        
        // Recent users
        $recentUsers = User::orderBy('created_at', 'desc')
            ->limit(3)
            ->get();
            
        foreach ($recentUsers as $user) {
            $activities[] = [
                'type' => 'user_registered',
                'message' => "User baru {$user->name} bergabung",
                'time' => $user->created_at,
                'icon' => 'user-plus',
                'color' => 'green',
            ];
        }
        
        // Sort by time
        usort($activities, function ($a, $b) {
            return $b['time'] <=> $a['time'];
        });
        
        return array_slice($activities, 0, 10);
    }

    /**
     * Get quick stats for AJAX requests
     */
    public function quickStats(): \Illuminate\Http\JsonResponse
    {
        $stats = [
            'articles_today' => Article::whereDate('created_at', today())->count(),
            'views_today' => rand(50, 500), // Simulasi - implementasi nyata perlu tracking
            'users_online' => rand(5, 50), // Simulasi - implementasi nyata perlu session tracking
            'pending_articles' => Article::where('status', 'draft')->count(),
        ];
        
        return response()->json($stats);
    }

    /**
     * Export dashboard data
     */
    public function export(Request $request)
    {
        $type = $request->get('type', 'overview');
        
        switch ($type) {
            case 'articles':
                return $this->exportArticles();
            case 'users':
                return $this->exportUsers();
            case 'categories':
                return $this->exportCategories();
            default:
                return $this->exportOverview();
        }
    }

    /**
     * Export overview data
     */
    private function exportOverview()
    {
        $data = [
            'generated_at' => now()->toDateTimeString(),
            'total_articles' => Article::count(),
            'published_articles' => Article::where('status', 'published')->count(),
            'draft_articles' => Article::where('status', 'draft')->count(),
            'total_categories' => Category::count(),
            'total_users' => User::count(),
            'total_views' => Article::sum('views_count'),
        ];
        
        return response()->json($data);
    }

    /**
     * Export articles data
     */
    private function exportArticles()
    {
        $articles = Article::with(['user', 'category'])
            ->select(['id', 'title', 'status', 'views_count', 'user_id', 'category_id', 'created_at'])
            ->get()
            ->map(function ($article) {
                return [
                    'id' => $article->id,
                    'title' => $article->title,
                    'status' => $article->status,
                    'author' => $article->user->name,
                    'category' => $article->category->name,
                    'views' => $article->views_count,
                    'created_at' => $article->created_at->toDateString(),
                ];
            });
        
        return response()->json([
            'generated_at' => now()->toDateTimeString(),
            'total' => $articles->count(),
            'data' => $articles,
        ]);
    }

    /**
     * Export users data
     */
    private function exportUsers()
    {
        $users = User::withCount('articles')
            ->select(['id', 'name', 'email', 'role', 'is_active', 'created_at'])
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'status' => $user->is_active ? 'Active' : 'Inactive',
                    'articles_count' => $user->articles_count,
                    'joined_at' => $user->created_at->toDateString(),
                ];
            });
        
        return response()->json([
            'generated_at' => now()->toDateTimeString(),
            'total' => $users->count(),
            'data' => $users,
        ]);
    }

    /**
     * Export categories data
     */
    private function exportCategories()
    {
        $categories = Category::withCount('articles')
            ->select(['id', 'name', 'slug', 'is_active', 'is_featured', 'created_at'])
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'status' => $category->is_active ? 'Active' : 'Inactive',
                    'featured' => $category->is_featured ? 'Yes' : 'No',
                    'articles_count' => $category->articles_count,
                    'created_at' => $category->created_at->toDateString(),
                ];
            });
        
        return response()->json([
            'generated_at' => now()->toDateTimeString(),
            'total' => $categories->count(),
            'data' => $categories,
        ]);
    }
}

