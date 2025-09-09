<?php

/**
 * Home Controller
 * 
 * Controller untuk halaman utama website yang menampilkan
 * artikel featured, kategori, dan konten homepage lainnya.
 * 
 * @package Education CMS
 */

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the homepage
     * 
     * Menampilkan halaman utama dengan artikel featured,
     * artikel terbaru, kategori populer, dan statistik.
     */
    public function index(): View
    {
        // Artikel sticky (pinned) - ditampilkan paling atas
        $stickyArticles = Article::published()
            ->sticky()
            ->with(['user', 'category'])
            ->orderBy('published_at', 'desc')
            ->limit(2)
            ->get();

        // Artikel featured - artikel unggulan
        $featuredArticles = Article::published()
            ->featured()
            ->with(['user', 'category'])
            ->orderBy('published_at', 'desc')
            ->limit(config('cms.content.featured_articles_count', 3))
            ->get();

        // Artikel terbaru
        $latestArticles = Article::published()
            ->with(['user', 'category'])
            ->orderBy('published_at', 'desc')
            ->limit(8)
            ->get();

        // Artikel populer berdasarkan views
        $popularArticles = Article::published()
            ->with(['user', 'category'])
            ->orderBy('views_count', 'desc')
            ->limit(config('cms.content.popular_articles_count', 5))
            ->get();

        // Kategori featured
        $featuredCategories = Category::active()
            ->featured()
            ->withCount('publishedArticles')
            ->ordered()
            ->limit(6)
            ->get();

        // Statistik website
        $stats = [
            'total_articles' => Article::published()->count(),
            'total_categories' => Category::active()->count(),
            'total_views' => Article::published()->sum('views_count'),
            'total_authors' => Article::published()->distinct('user_id')->count('user_id'),
        ];

        // SEO data
        $seoData = [
            'title' => config('cms.seo.default_title'),
            'description' => config('cms.seo.default_description'),
            'keywords' => config('cms.seo.default_keywords'),
            'image' => asset(config('cms.seo.default_image')),
            'url' => url('/'),
        ];

        return view('home', compact(
            'stickyArticles',
            'featuredArticles', 
            'latestArticles',
            'popularArticles',
            'featuredCategories',
            'stats',
            'seoData'
        ));
    }

    /**
     * Display about page
     */
    public function about(): View
    {
        $seoData = [
            'title' => 'Tentang Kami - ' . config('cms.site.name'),
            'description' => 'Pelajari lebih lanjut tentang ' . config('cms.site.name') . ' dan misi kami dalam menyediakan konten pendidikan berkualitas.',
            'keywords' => 'tentang kami, profil, visi misi, pendidikan',
            'url' => route('about'),
        ];

        return view('pages.about', compact('seoData'));
    }

    /**
     * Display contact page
     */
    public function contact(): View
    {
        $seoData = [
            'title' => 'Kontak Kami - ' . config('cms.site.name'),
            'description' => 'Hubungi kami untuk pertanyaan, saran, atau kerjasama. Kami siap membantu Anda.',
            'keywords' => 'kontak, hubungi kami, alamat, telepon, email',
            'url' => route('contact'),
        ];

        return view('pages.contact', compact('seoData'));
    }

    /**
     * Handle contact form submission
     */
    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'subject.required' => 'Subjek wajib diisi.',
            'message.required' => 'Pesan wajib diisi.',
            'message.min' => 'Pesan minimal 10 karakter.',
        ]);

        // Di sini bisa ditambahkan logic untuk mengirim email
        // atau menyimpan pesan ke database
        
        // Untuk saat ini, hanya redirect dengan pesan sukses
        return redirect()->route('contact')
            ->with('success', 'Terima kasih! Pesan Anda telah terkirim. Kami akan segera merespons.');
    }

    /**
     * Display privacy policy page
     */
    public function privacy(): View
    {
        $seoData = [
            'title' => 'Kebijakan Privasi - ' . config('cms.site.name'),
            'description' => 'Kebijakan privasi dan perlindungan data pribadi pengguna ' . config('cms.site.name'),
            'keywords' => 'kebijakan privasi, perlindungan data, privasi',
            'url' => route('privacy'),
        ];

        return view('pages.privacy', compact('seoData'));
    }

    /**
     * Display terms of service page
     */
    public function terms(): View
    {
        $seoData = [
            'title' => 'Syarat & Ketentuan - ' . config('cms.site.name'),
            'description' => 'Syarat dan ketentuan penggunaan layanan ' . config('cms.site.name'),
            'keywords' => 'syarat ketentuan, terms of service, aturan penggunaan',
            'url' => route('terms'),
        ];

        return view('pages.terms', compact('seoData'));
    }

    /**
     * Display disclaimer page
     */
    public function disclaimer(): View
    {
        $seoData = [
            'title' => 'Disclaimer - ' . config('cms.site.name'),
            'description' => 'Disclaimer dan batasan tanggung jawab ' . config('cms.site.name'),
            'keywords' => 'disclaimer, batasan tanggung jawab, penyangkalan',
            'url' => route('disclaimer'),
        ];

        return view('pages.disclaimer', compact('seoData'));
    }

    /**
     * Generate and display sitemap
     */
    public function sitemap()
    {
        // Cache sitemap untuk performa
        $sitemap = cache()->remember('sitemap', config('cms.cache.sitemap_ttl', 86400), function () {
            $urls = [];

            // Homepage
            $urls[] = [
                'url' => url('/'),
                'lastmod' => now()->toISOString(),
                'changefreq' => 'daily',
                'priority' => '1.0'
            ];

            // Static pages
            $staticPages = [
                'articles' => ['changefreq' => 'daily', 'priority' => '0.9'],
                'categories' => ['changefreq' => 'weekly', 'priority' => '0.8'],
                'about' => ['changefreq' => 'monthly', 'priority' => '0.7'],
                'contact' => ['changefreq' => 'monthly', 'priority' => '0.6'],
            ];

            foreach ($staticPages as $page => $config) {
                $urls[] = [
                    'url' => route($page),
                    'lastmod' => now()->toISOString(),
                    'changefreq' => $config['changefreq'],
                    'priority' => $config['priority']
                ];
            }

            // Articles
            Article::published()
                ->select(['slug', 'updated_at'])
                ->chunk(100, function ($articles) use (&$urls) {
                    foreach ($articles as $article) {
                        $urls[] = [
                            'url' => route('articles.show', $article->slug),
                            'lastmod' => $article->updated_at->toISOString(),
                            'changefreq' => 'weekly',
                            'priority' => '0.8'
                        ];
                    }
                });

            // Categories
            Category::active()
                ->select(['slug', 'updated_at'])
                ->chunk(100, function ($categories) use (&$urls) {
                    foreach ($categories as $category) {
                        $urls[] = [
                            'url' => route('categories.show', $category->slug),
                            'lastmod' => $category->updated_at->toISOString(),
                            'changefreq' => 'weekly',
                            'priority' => '0.7'
                        ];
                    }
                });

            return $urls;
        });

        return response()->view('sitemap', compact('sitemap'))
            ->header('Content-Type', 'application/xml');
    }
}

