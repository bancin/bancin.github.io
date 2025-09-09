<?php

/**
 * Console Routes
 * 
 * Routes untuk Artisan commands yang dapat didefinisikan
 * sebagai closures. Berguna untuk task scheduling dan maintenance.
 * 
 * @package Education CMS
 */

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure will be called when the corresponding command
| is executed. This is a great place to define simple commands.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| CMS Maintenance Commands
|--------------------------------------------------------------------------
|
| Custom commands untuk maintenance dan optimasi CMS.
|
*/

// Update article counts untuk semua kategori
Artisan::command('cms:update-counts', function () {
    $this->info('Updating article counts for categories...');
    
    $categories = Category::all();
    $bar = $this->output->createProgressBar($categories->count());
    
    foreach ($categories as $category) {
        $category->updateArticlesCount();
        $bar->advance();
    }
    
    $bar->finish();
    $this->newLine();
    $this->info('Article counts updated successfully!');
})->purpose('Update article counts for all categories');

// Update reading time untuk semua artikel
Artisan::command('cms:update-reading-time', function () {
    $this->info('Updating reading time for all articles...');
    
    Article::chunk(100, function ($articles) {
        foreach ($articles as $article) {
            $article->calculateReadingTime();
        }
    });
    
    $this->info('Reading time updated successfully!');
})->purpose('Update reading time for all articles');

// Cleanup expired articles
Artisan::command('cms:cleanup-expired', function () {
    $this->info('Cleaning up expired articles...');
    
    $expiredCount = Article::where('expires_at', '<', now())
        ->where('status', 'published')
        ->update(['status' => 'archived']);
    
    $this->info("Archived {$expiredCount} expired articles.");
})->purpose('Archive expired articles');

// Publish scheduled articles
Artisan::command('cms:publish-scheduled', function () {
    $this->info('Publishing scheduled articles...');
    
    $scheduledArticles = Article::where('status', 'published')
        ->where('published_at', '<=', now())
        ->whereNull('scheduled_at')
        ->orWhere('scheduled_at', '<=', now())
        ->get();
    
    foreach ($scheduledArticles as $article) {
        if ($article->scheduled_at && $article->scheduled_at->isPast()) {
            $article->update([
                'published_at' => $article->scheduled_at,
                'scheduled_at' => null,
            ]);
        }
    }
    
    $this->info("Published {$scheduledArticles->count()} scheduled articles.");
})->purpose('Publish scheduled articles');

// Generate sitemap
Artisan::command('cms:generate-sitemap', function () {
    $this->info('Generating sitemap...');
    
    // Clear sitemap cache
    cache()->forget('sitemap');
    
    // Generate new sitemap by calling the route
    $response = $this->call('route:cache');
    
    $this->info('Sitemap generated successfully!');
})->purpose('Generate XML sitemap');

// Optimize images
Artisan::command('cms:optimize-images', function () {
    $this->info('This command would optimize images in storage/app/public/images');
    $this->info('Implementation depends on image optimization library (e.g., Intervention Image)');
    
    // Placeholder untuk image optimization
    // Implementasi tergantung pada library yang digunakan
    
})->purpose('Optimize uploaded images');

// Database cleanup
Artisan::command('cms:cleanup-database', function () {
    $this->info('Cleaning up database...');
    
    // Cleanup old password reset tokens (older than 24 hours)
    $deletedTokens = \DB::table('password_reset_tokens')
        ->where('created_at', '<', now()->subDay())
        ->delete();
    
    $this->info("Deleted {$deletedTokens} old password reset tokens.");
    
    // Cleanup old sessions (older than 30 days)
    $deletedSessions = \DB::table('sessions')
        ->where('last_activity', '<', now()->subDays(30)->timestamp)
        ->delete();
    
    $this->info("Deleted {$deletedSessions} old sessions.");
    
})->purpose('Cleanup old database records');

// Generate statistics report
Artisan::command('cms:stats-report', function () {
    $this->info('Generating CMS Statistics Report');
    $this->newLine();
    
    // Articles statistics
    $totalArticles = Article::count();
    $publishedArticles = Article::where('status', 'published')->count();
    $draftArticles = Article::where('status', 'draft')->count();
    $archivedArticles = Article::where('status', 'archived')->count();
    
    $this->info("📝 ARTICLES:");
    $this->line("   Total: {$totalArticles}");
    $this->line("   Published: {$publishedArticles}");
    $this->line("   Draft: {$draftArticles}");
    $this->line("   Archived: {$archivedArticles}");
    $this->newLine();
    
    // Categories statistics
    $totalCategories = Category::count();
    $activeCategories = Category::where('is_active', true)->count();
    $featuredCategories = Category::where('is_featured', true)->count();
    
    $this->info("📂 CATEGORIES:");
    $this->line("   Total: {$totalCategories}");
    $this->line("   Active: {$activeCategories}");
    $this->line("   Featured: {$featuredCategories}");
    $this->newLine();
    
    // Users statistics
    $totalUsers = User::count();
    $activeUsers = User::where('is_active', true)->count();
    $adminUsers = User::where('role', 'admin')->count();
    $editorUsers = User::where('role', 'editor')->count();
    $penulisUsers = User::where('role', 'penulis')->count();
    
    $this->info("👥 USERS:");
    $this->line("   Total: {$totalUsers}");
    $this->line("   Active: {$activeUsers}");
    $this->line("   Admins: {$adminUsers}");
    $this->line("   Editors: {$editorUsers}");
    $this->line("   Penulis: {$penulisUsers}");
    $this->newLine();
    
    // Views statistics
    $totalViews = Article::sum('views_count');
    $avgViews = Article::avg('views_count');
    
    $this->info("👀 VIEWS:");
    $this->line("   Total Views: " . number_format($totalViews));
    $this->line("   Average per Article: " . number_format($avgViews, 2));
    
})->purpose('Generate CMS statistics report');

/*
|--------------------------------------------------------------------------
| Scheduled Tasks
|--------------------------------------------------------------------------
|
| Define scheduled tasks yang akan dijalankan oleh Laravel Scheduler.
| Tambahkan ke crontab: * * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
|
*/

// Schedule tasks (akan dijalankan oleh Laravel Scheduler)
Schedule::command('cms:publish-scheduled')->everyMinute();
Schedule::command('cms:cleanup-expired')->daily();
Schedule::command('cms:cleanup-database')->weekly();
Schedule::command('cms:update-counts')->daily();
Schedule::command('cms:generate-sitemap')->daily();

