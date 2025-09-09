<?php

/**
 * CMS Configuration
 * 
 * Konfigurasi khusus untuk sistem CMS Pendidikan.
 * Berisi pengaturan untuk fitur-fitur CMS seperti SEO,
 * Google AdSense, social media, dan lain-lain.
 * 
 * @package Education CMS
 */

return [

    /*
    |--------------------------------------------------------------------------
    | CMS General Settings
    |--------------------------------------------------------------------------
    |
    | Pengaturan umum untuk CMS seperti nama situs, tagline, dan deskripsi.
    |
    */

    'site' => [
        'name' => env('APP_NAME', 'Education CMS'),
        'tagline' => 'Platform Pembelajaran Online Terlengkap',
        'description' => 'Platform pembelajaran online dengan artikel, tutorial, dan informasi beasiswa terbaru untuk mendukung perjalanan pendidikan Anda.',
        'logo' => '/images/logo.png',
        'favicon' => '/images/favicon.ico',
        'email' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
        'phone' => '+62 812-3456-7890',
        'address' => 'Jakarta, Indonesia',
    ],

    /*
    |--------------------------------------------------------------------------
    | SEO Configuration
    |--------------------------------------------------------------------------
    |
    | Pengaturan SEO default untuk semua halaman.
    |
    */

    'seo' => [
        'default_title' => env('SEO_DEFAULT_TITLE', 'Education CMS - Platform Pembelajaran Online'),
        'default_description' => env('SEO_DEFAULT_DESCRIPTION', 'Platform pembelajaran online terlengkap dengan artikel, tutorial, dan informasi beasiswa terbaru'),
        'default_keywords' => env('SEO_DEFAULT_KEYWORDS', 'pendidikan,pembelajaran,tutorial,beasiswa,artikel'),
        'default_image' => '/images/og-image.jpg',
        'twitter_handle' => '@educationcms',
    ],

    /*
    |--------------------------------------------------------------------------
    | Google AdSense Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi untuk integrasi Google AdSense.
    |
    */

    'adsense' => [
        'client_id' => env('GOOGLE_ADSENSE_CLIENT_ID'),
        'enabled' => !empty(env('GOOGLE_ADSENSE_CLIENT_ID')),
        'slots' => [
            'header' => env('GOOGLE_ADSENSE_SLOT_HEADER'),
            'sidebar' => env('GOOGLE_ADSENSE_SLOT_SIDEBAR'),
            'footer' => env('GOOGLE_ADSENSE_SLOT_FOOTER'),
            'article' => env('GOOGLE_ADSENSE_SLOT_ARTICLE'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Social Media Configuration
    |--------------------------------------------------------------------------
    |
    | Link ke akun social media untuk ditampilkan di website.
    |
    */

    'social' => [
        'facebook' => env('SOCIAL_FACEBOOK'),
        'twitter' => env('SOCIAL_TWITTER'),
        'instagram' => env('SOCIAL_INSTAGRAM'),
        'youtube' => env('SOCIAL_YOUTUBE'),
        'linkedin' => env('SOCIAL_LINKEDIN'),
        'telegram' => env('SOCIAL_TELEGRAM'),
        'whatsapp' => env('SOCIAL_WHATSAPP'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Analytics Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi untuk Google Analytics dan Google Tag Manager.
    |
    */

    'analytics' => [
        'google_analytics_id' => env('GOOGLE_ANALYTICS_ID'),
        'google_tag_manager_id' => env('GOOGLE_TAG_MANAGER_ID'),
        'facebook_pixel_id' => env('FACEBOOK_PIXEL_ID'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Content Configuration
    |--------------------------------------------------------------------------
    |
    | Pengaturan untuk konten seperti pagination, upload, dan lain-lain.
    |
    */

    'content' => [
        'articles_per_page' => env('ARTICLES_PER_PAGE', 12),
        'admin_items_per_page' => env('ADMIN_ITEMS_PER_PAGE', 20),
        'excerpt_length' => 150,
        'related_articles_count' => 4,
        'popular_articles_count' => 5,
        'featured_articles_count' => 3,
    ],

    /*
    |--------------------------------------------------------------------------
    | Upload Configuration
    |--------------------------------------------------------------------------
    |
    | Pengaturan untuk upload file dan gambar.
    |
    */

    'upload' => [
        'max_image_size' => env('MAX_IMAGE_SIZE', 2048), // KB
        'allowed_image_types' => explode(',', env('ALLOWED_IMAGE_TYPES', 'jpg,jpeg,png,webp')),
        'image_quality' => 85,
        'thumbnail_sizes' => [
            'small' => [300, 200],
            'medium' => [600, 400],
            'large' => [1200, 800],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Feature Flags
    |--------------------------------------------------------------------------
    |
    | Pengaturan untuk mengaktifkan/menonaktifkan fitur tertentu.
    |
    */

    'features' => [
        'comments' => env('ENABLE_COMMENTS', true),
        'social_sharing' => env('ENABLE_SOCIAL_SHARING', true),
        'newsletter' => env('ENABLE_NEWSLETTER', true),
        'search' => env('ENABLE_SEARCH', true),
        'dark_mode' => env('ENABLE_DARK_MODE', true),
        'reading_time' => env('ENABLE_READING_TIME', true),
        'article_views' => env('ENABLE_ARTICLE_VIEWS', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Menu Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi menu navigasi utama.
    |
    */

    'menu' => [
        'main' => [
            ['name' => 'Beranda', 'url' => '/', 'icon' => 'home'],
            ['name' => 'Artikel', 'url' => '/artikel', 'icon' => 'document-text'],
            ['name' => 'Tutorial', 'url' => '/tutorial', 'icon' => 'academic-cap'],
            ['name' => 'Beasiswa', 'url' => '/beasiswa', 'icon' => 'currency-dollar'],
            ['name' => 'Tentang', 'url' => '/tentang', 'icon' => 'information-circle'],
            ['name' => 'Kontak', 'url' => '/kontak', 'icon' => 'mail'],
        ],
        'footer' => [
            'Kebijakan Privasi' => '/kebijakan-privasi',
            'Syarat & Ketentuan' => '/syarat-ketentuan',
            'Disclaimer' => '/disclaimer',
            'Sitemap' => '/sitemap.xml',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Roles Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi role dan permission untuk user.
    |
    */

    'roles' => [
        'admin' => [
            'name' => 'Administrator',
            'description' => 'Akses penuh ke semua fitur sistem',
            'permissions' => ['*'],
        ],
        'editor' => [
            'name' => 'Editor',
            'description' => 'Dapat mengelola semua konten dan user',
            'permissions' => [
                'articles.create', 'articles.edit', 'articles.delete', 'articles.publish',
                'categories.create', 'categories.edit', 'categories.delete',
                'users.view', 'users.edit',
            ],
        ],
        'penulis' => [
            'name' => 'Penulis',
            'description' => 'Dapat membuat dan mengedit artikel sendiri',
            'permissions' => [
                'articles.create', 'articles.edit.own', 'articles.delete.own',
                'categories.view',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Cache Configuration
    |--------------------------------------------------------------------------
    |
    | Pengaturan cache untuk performa yang lebih baik.
    |
    */

    'cache' => [
        'articles_ttl' => 3600, // 1 hour
        'categories_ttl' => 7200, // 2 hours
        'popular_articles_ttl' => 1800, // 30 minutes
        'sitemap_ttl' => 86400, // 24 hours
    ],

];

