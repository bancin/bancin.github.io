<?php

/**
 * Web Routes
 * 
 * Routes untuk aplikasi CMS Pendidikan.
 * Mencakup routes untuk frontend, admin panel, dan API endpoints.
 * 
 * @package Education CMS
 */

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
|
| Routes untuk halaman frontend yang dapat diakses oleh pengunjung.
| Semua routes ini menggunakan SEO-friendly URLs.
|
*/

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Static Pages
Route::get('/tentang', [HomeController::class, 'about'])->name('about');
Route::get('/kontak', [HomeController::class, 'contact'])->name('contact');
Route::post('/kontak', [HomeController::class, 'contactSubmit'])->name('contact.submit');
Route::get('/kebijakan-privasi', [HomeController::class, 'privacy'])->name('privacy');
Route::get('/syarat-ketentuan', [HomeController::class, 'terms'])->name('terms');
Route::get('/disclaimer', [HomeController::class, 'disclaimer'])->name('disclaimer');

// Sitemap
Route::get('/sitemap.xml', [HomeController::class, 'sitemap'])->name('sitemap');

// Articles Routes
Route::prefix('artikel')->name('articles.')->group(function () {
    Route::get('/', [ArticleController::class, 'index'])->name('index');
    Route::get('/cari', [ArticleController::class, 'search'])->name('search');
    Route::get('/tag/{tag}', [ArticleController::class, 'byTag'])->name('tag');
    Route::get('/{slug}', [ArticleController::class, 'show'])->name('show');
});

// Categories Routes
Route::prefix('kategori')->name('categories.')->group(function () {
    Route::get('/', [CategoryController::class, 'index'])->name('index');
    Route::get('/hierarchy', [CategoryController::class, 'hierarchy'])->name('hierarchy');
    Route::get('/popular', [CategoryController::class, 'popular'])->name('popular');
    Route::get('/search', [CategoryController::class, 'search'])->name('search');
    Route::get('/{slug}', [CategoryController::class, 'show'])->name('show');
});

// Tutorial Routes (alias untuk kategori tutorial)
Route::prefix('tutorial')->name('tutorial.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('categories.show', 'tutorial');
    })->name('index');
    
    Route::get('/{slug}', [ArticleController::class, 'byCategory'])->name('show');
});

// Beasiswa Routes (alias untuk kategori beasiswa)
Route::prefix('beasiswa')->name('beasiswa.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('categories.show', 'beasiswa');
    })->name('index');
    
    Route::get('/{slug}', [ArticleController::class, 'byCategory'])->name('show');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
|
| Routes untuk autentikasi menggunakan Laravel Breeze.
| Termasuk login, register, forgot password, dll.
|
*/

require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| User Profile Routes
|--------------------------------------------------------------------------
|
| Routes untuk profil user yang sudah login.
|
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Public profile view
    Route::get('/profile/{user:username}', [ProfileController::class, 'show'])->name('profile.show');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Routes untuk admin panel. Semua routes ini memerlukan autentikasi
| dan role yang sesuai (admin, editor, atau penulis).
|
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard - accessible by all authenticated users
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    
    // Quick stats API for dashboard
    Route::get('/api/quick-stats', [DashboardController::class, 'quickStats'])->name('api.quick-stats');
    Route::get('/export/{type?}', [DashboardController::class, 'export'])->name('export');
    
    /*
    |--------------------------------------------------------------------------
    | Article Management Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('articles')->name('articles.')->group(function () {
        // List articles - all roles can view
        Route::get('/', [App\Http\Controllers\Admin\ArticleController::class, 'index'])->name('index');
        
        // Create article - penulis, editor, admin
        Route::middleware('role:penulis,editor,admin')->group(function () {
            Route::get('/create', [App\Http\Controllers\Admin\ArticleController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\Admin\ArticleController::class, 'store'])->name('store');
        });
        
        // View article - all roles
        Route::get('/{article}', [App\Http\Controllers\Admin\ArticleController::class, 'show'])->name('show');
        
        // Edit article - owner, editor, admin
        Route::get('/{article}/edit', [App\Http\Controllers\Admin\ArticleController::class, 'edit'])->name('edit');
        Route::put('/{article}', [App\Http\Controllers\Admin\ArticleController::class, 'update'])->name('update');
        
        // Delete article - owner (if draft), editor, admin
        Route::delete('/{article}', [App\Http\Controllers\Admin\ArticleController::class, 'destroy'])->name('destroy');
        
        // Publish/Unpublish - editor, admin only
        Route::middleware('role:editor,admin')->group(function () {
            Route::patch('/{article}/publish', [App\Http\Controllers\Admin\ArticleController::class, 'publish'])->name('publish');
            Route::patch('/{article}/unpublish', [App\Http\Controllers\Admin\ArticleController::class, 'unpublish'])->name('unpublish');
        });
        
        // Bulk actions - editor, admin only
        Route::middleware('role:editor,admin')->group(function () {
            Route::post('/bulk-action', [App\Http\Controllers\Admin\ArticleController::class, 'bulkAction'])->name('bulk-action');
        });
        
        // Image upload
        Route::post('/upload-image', [App\Http\Controllers\Admin\ArticleController::class, 'uploadImage'])->name('upload-image');
    });
    
    /*
    |--------------------------------------------------------------------------
    | Category Management Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('categories')->name('categories.')->group(function () {
        // List categories - all roles can view
        Route::get('/', [App\Http\Controllers\Admin\CategoryController::class, 'index'])->name('index');
        
        // Create category - editor, admin only
        Route::middleware('role:editor,admin')->group(function () {
            Route::get('/create', [App\Http\Controllers\Admin\CategoryController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\Admin\CategoryController::class, 'store'])->name('store');
        });
        
        // View category - all roles
        Route::get('/{category}', [App\Http\Controllers\Admin\CategoryController::class, 'show'])->name('show');
        
        // Edit category - editor, admin only
        Route::middleware('role:editor,admin')->group(function () {
            Route::get('/{category}/edit', [App\Http\Controllers\Admin\CategoryController::class, 'edit'])->name('edit');
            Route::put('/{category}', [App\Http\Controllers\Admin\CategoryController::class, 'update'])->name('update');
        });
        
        // Delete category - admin only
        Route::middleware('role:admin')->group(function () {
            Route::delete('/{category}', [App\Http\Controllers\Admin\CategoryController::class, 'destroy'])->name('destroy');
        });
        
        // Bulk actions - editor, admin only
        Route::middleware('role:editor,admin')->group(function () {
            Route::post('/bulk-action', [App\Http\Controllers\Admin\CategoryController::class, 'bulkAction'])->name('bulk-action');
        });
    });
    
    /*
    |--------------------------------------------------------------------------
    | User Management Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('users')->name('users.')->middleware('role:editor,admin')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('index');
        Route::get('/{user}', [App\Http\Controllers\Admin\UserController::class, 'show'])->name('show');
        
        // Admin only routes
        Route::middleware('role:admin')->group(function () {
            Route::get('/create', [App\Http\Controllers\Admin\UserController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\Admin\UserController::class, 'store'])->name('store');
            Route::get('/{user}/edit', [App\Http\Controllers\Admin\UserController::class, 'edit'])->name('edit');
            Route::put('/{user}', [App\Http\Controllers\Admin\UserController::class, 'update'])->name('update');
            Route::delete('/{user}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('destroy');
            Route::patch('/{user}/toggle-status', [App\Http\Controllers\Admin\UserController::class, 'toggleStatus'])->name('toggle-status');
        });
    });
    
    /*
    |--------------------------------------------------------------------------
    | Settings Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('settings')->name('settings.')->middleware('role:admin')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('index');
        Route::get('/general', [App\Http\Controllers\Admin\SettingsController::class, 'general'])->name('general');
        Route::get('/seo', [App\Http\Controllers\Admin\SettingsController::class, 'seo'])->name('seo');
        Route::get('/social', [App\Http\Controllers\Admin\SettingsController::class, 'social'])->name('social');
        Route::get('/adsense', [App\Http\Controllers\Admin\SettingsController::class, 'adsense'])->name('adsense');
        Route::post('/update', [App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('update');
    });
    
    /*
    |--------------------------------------------------------------------------
    | Media/File Management Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('media')->name('media.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\MediaController::class, 'index'])->name('index');
        Route::post('/upload', [App\Http\Controllers\Admin\MediaController::class, 'upload'])->name('upload');
        Route::delete('/{media}', [App\Http\Controllers\Admin\MediaController::class, 'destroy'])->name('destroy');
    });
});

/*
|--------------------------------------------------------------------------
| API Routes (untuk AJAX requests)
|--------------------------------------------------------------------------
|
| Routes untuk API endpoints yang digunakan oleh frontend
| untuk fitur seperti search, autocomplete, dll.
|
*/

Route::prefix('api')->name('api.')->group(function () {
    // Public API endpoints
    Route::get('/articles/popular', function () {
        return response()->json(
            \App\Models\Article::published()
                ->with(['user', 'category'])
                ->orderBy('views_count', 'desc')
                ->limit(10)
                ->get()
        );
    })->name('articles.popular');
    
    Route::get('/articles/recent', function () {
        return response()->json(
            \App\Models\Article::published()
                ->with(['user', 'category'])
                ->orderBy('published_at', 'desc')
                ->limit(10)
                ->get()
        );
    })->name('articles.recent');
    
    Route::get('/categories/popular', [CategoryController::class, 'popular'])->name('categories.popular');
    
    // Search suggestions
    Route::get('/search/suggestions', function (Illuminate\Http\Request $request) {
        $query = $request->get('q', '');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }
        
        $articles = \App\Models\Article::published()
            ->where('title', 'like', "%{$query}%")
            ->select(['title', 'slug'])
            ->limit(5)
            ->get();
            
        return response()->json($articles);
    })->name('search.suggestions');
});

/*
|--------------------------------------------------------------------------
| Fallback Route
|--------------------------------------------------------------------------
|
| Route untuk menangani 404 errors dengan halaman custom.
|
*/

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});

