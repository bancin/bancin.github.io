# Education CMS - Sistem CMS Laravel 11 untuk Website Pendidikan

![Laravel](https://img.shields.io/badge/Laravel-11.x-red.svg)
![PHP](https://img.shields.io/badge/PHP-8.2+-blue.svg)
![TailwindCSS](https://img.shields.io/badge/TailwindCSS-3.x-cyan.svg)
![Alpine.js](https://img.shields.io/badge/Alpine.js-3.x-green.svg)
![License](https://img.shields.io/badge/License-MIT-yellow.svg)

Sistem CMS berbasis Laravel 11 yang dirancang khusus untuk website pendidikan dengan fitur lengkap, modern, dan responsif. Dilengkapi dengan TailwindCSS untuk styling yang elegan dan Alpine.js untuk interaktivitas yang smooth.

## 🚀 Fitur Utama

### 📚 Content Management System
- **Artikel Management**: CRUD artikel dengan editor rich text
- **Kategori Hierarkis**: Sistem kategori dengan sub-kategori
- **SEO Optimized**: Meta title, description, keywords, dan slug URL ramah SEO
- **Media Management**: Upload dan manajemen gambar dengan optimasi otomatis
- **Draft & Publish**: Sistem draft dan penjadwalan publikasi

### 👥 User Management
- **Role-based Access Control**: Admin, Editor, dan Penulis dengan permission berbeda
- **Laravel Breeze Authentication**: Sistem autentikasi yang aman dan modern
- **User Profiles**: Profil lengkap dengan bio, social media, dan avatar
- **Activity Tracking**: Pelacakan aktivitas user dan statistik

### 🎨 Frontend Modern
- **Responsive Design**: Tampilan optimal di desktop, tablet, dan mobile
- **TailwindCSS**: Styling modern dengan utility-first approach
- **Alpine.js**: Interaktivitas JavaScript yang ringan dan powerful
- **Dark Mode Support**: Tema gelap dan terang dengan toggle otomatis
- **Progressive Web App**: Dukungan PWA untuk pengalaman mobile yang lebih baik

### 🔍 Search & Navigation
- **Advanced Search**: Pencarian artikel dengan filter kategori dan tag
- **Auto-complete**: Saran pencarian real-time
- **Related Articles**: Artikel terkait berdasarkan kategori dan tag
- **Breadcrumb Navigation**: Navigasi hierarkis yang jelas
- **Table of Contents**: Daftar isi otomatis untuk artikel panjang

### 📊 Analytics & SEO
- **Google Analytics Integration**: Pelacakan pengunjung dan perilaku user
- **Google AdSense Integration**: Monetisasi dengan iklan yang tidak mengganggu UX
- **Reading Time**: Estimasi waktu baca artikel
- **Social Sharing**: Tombol share ke berbagai platform social media
- **Sitemap XML**: Sitemap otomatis untuk SEO

### 🎯 Fitur Khusus Pendidikan
- **Tutorial Section**: Bagian khusus untuk tutorial step-by-step
- **Beasiswa Information**: Informasi beasiswa dalam dan luar negeri
- **Difficulty Levels**: Level kesulitan untuk setiap artikel (Pemula, Menengah, Lanjutan)
- **Code Highlighting**: Syntax highlighting untuk kode programming
- **Mathematical Formulas**: Dukungan untuk formula matematika

## 🛠️ Tech Stack

- **Backend**: Laravel 11, PHP 8.2+
- **Frontend**: TailwindCSS 3.x, Alpine.js 3.x
- **Database**: MySQL 8.0+ / PostgreSQL 13+
- **Build Tools**: Vite 5.x
- **Package Manager**: Composer, NPM
- **Additional**: Intervention Image, Spatie Sluggable, League CommonMark

## 📋 Requirements

- PHP 8.2 atau lebih tinggi
- Composer 2.x
- Node.js 18.x atau lebih tinggi
- NPM 8.x atau lebih tinggi
- MySQL 8.0+ atau PostgreSQL 13+
- Web server (Apache/Nginx)

## 🚀 Installation

### 1. Clone Repository

```bash
git clone https://github.com/bancin/education-cms.git
cd education-cms
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### 3. Environment Setup

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Database Configuration

Edit file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=education_cms
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 5. Database Migration & Seeding

```bash
# Run migrations
php artisan migrate

# Seed database with sample data
php artisan db:seed
```

### 6. Build Assets

```bash
# Development build
npm run dev

# Production build
npm run build

# Watch for changes (development)
npm run watch
```

### 7. Storage Link

```bash
# Create storage symbolic link
php artisan storage:link
```

### 8. Start Development Server

```bash
# Start Laravel development server
php artisan serve

# Start Vite development server (in another terminal)
npm run dev
```

Aplikasi akan tersedia di `http://localhost:8000`

## 👤 Default User Accounts

Setelah menjalankan seeder, Anda dapat login dengan akun berikut:

### Administrator
- **Email**: admin@educationcms.com
- **Password**: password
- **Role**: Admin (akses penuh)

### Editor
- **Email**: editor@educationcms.com
- **Password**: password
- **Role**: Editor (manajemen konten)

### Penulis
- **Email**: sarah@educationcms.com
- **Password**: password
- **Role**: Penulis (buat artikel)

## 📁 Struktur Project

```
education-cms/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Admin panel controllers
│   │   │   ├── ArticleController.php
│   │   │   ├── CategoryController.php
│   │   │   └── HomeController.php
│   │   └── Middleware/         # Custom middleware
│   ├── Models/
│   │   ├── Article.php
│   │   ├── Category.php
│   │   └── User.php
│   └── Providers/
├── config/
│   ├── cms.php                 # CMS configuration
│   └── ...
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── css/
│   │   └── app.css            # Main CSS file
│   ├── js/
│   │   ├── app.js             # Main JavaScript file
│   │   └── bootstrap.js       # Bootstrap utilities
│   └── views/
│       ├── components/        # Blade components
│       ├── layouts/           # Layout templates
│       └── pages/             # Page templates
├── routes/
│   ├── web.php               # Web routes
│   ├── api.php               # API routes
│   └── console.php           # Console commands
├── public/
├── storage/
├── composer.json
├── package.json
├── tailwind.config.js
├── vite.config.js
└── README.md
```

## 🎨 Customization

### Theme Customization

Edit file `tailwind.config.js` untuk mengubah warna, font, dan styling:

```javascript
// Custom colors
colors: {
    primary: {
        50: '#eff6ff',
        500: '#3b82f6',
        600: '#2563eb',
        // ...
    }
}
```

### CMS Configuration

Edit file `config/cms.php` untuk mengubah pengaturan CMS:

```php
// Site information
'site' => [
    'name' => 'Your Education Site',
    'tagline' => 'Your Custom Tagline',
    // ...
],

// SEO settings
'seo' => [
    'default_title' => 'Your Default Title',
    // ...
],
```

### Google AdSense Integration

Tambahkan konfigurasi AdSense di file `.env`:

```env
GOOGLE_ADSENSE_CLIENT_ID=ca-pub-xxxxxxxxxx
GOOGLE_ADSENSE_SLOT_HEADER=xxxxxxxxxx
GOOGLE_ADSENSE_SLOT_SIDEBAR=xxxxxxxxxx
GOOGLE_ADSENSE_SLOT_FOOTER=xxxxxxxxxx
```

### Google Analytics Integration

Tambahkan tracking ID di file `.env`:

```env
GOOGLE_ANALYTICS_ID=G-XXXXXXXXXX
GOOGLE_TAG_MANAGER_ID=GTM-XXXXXXX
```

## 🔧 Artisan Commands

CMS ini dilengkapi dengan custom Artisan commands:

```bash
# Update article counts for categories
php artisan cms:update-counts

# Update reading time for all articles
php artisan cms:update-reading-time

# Cleanup expired articles
php artisan cms:cleanup-expired

# Publish scheduled articles
php artisan cms:publish-scheduled

# Generate sitemap
php artisan cms:generate-sitemap

# Generate statistics report
php artisan cms:stats-report

# Database cleanup
php artisan cms:cleanup-database
```

## 📱 API Endpoints

CMS menyediakan API endpoints untuk integrasi:

### Public Endpoints

```
GET /api/articles              # Get all published articles
GET /api/articles/{slug}       # Get single article
GET /api/articles/popular      # Get popular articles
GET /api/articles/recent       # Get recent articles
GET /api/categories            # Get all categories
GET /api/search?q={query}      # Search articles
GET /api/stats                 # Get site statistics
```

### Protected Endpoints (requires authentication)

```
GET /api/my/articles           # Get user's articles
POST /api/articles             # Create new article
PUT /api/articles/{id}         # Update article
DELETE /api/articles/{id}      # Delete article
```

## 🚀 Deployment

### Production Setup

1. **Server Requirements**:
   - PHP 8.2+ dengan extensions: BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML
   - Web server (Apache/Nginx)
   - MySQL 8.0+ atau PostgreSQL 13+
   - Composer
   - Node.js & NPM

2. **Environment Configuration**:
   ```bash
   # Set production environment
   APP_ENV=production
   APP_DEBUG=false
   
   # Configure database
   DB_CONNECTION=mysql
   DB_HOST=your_host
   DB_DATABASE=your_database
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

3. **Build & Deploy**:
   ```bash
   # Install dependencies
   composer install --optimize-autoloader --no-dev
   npm ci
   
   # Build assets
   npm run build
   
   # Run migrations
   php artisan migrate --force
   
   # Cache configuration
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   
   # Create storage link
   php artisan storage:link
   ```

### Hosting Recommendations

- **Shared Hosting**: Hostinger, Niagahoster, DomainRacer
- **VPS**: DigitalOcean, Vultr, Linode
- **Cloud**: AWS, Google Cloud, Azure
- **Laravel Hosting**: Laravel Forge, Ploi, RunCloud

## 🔒 Security

- CSRF Protection pada semua form
- XSS Protection dengan output escaping
- SQL Injection Protection dengan Eloquent ORM
- Rate Limiting pada API endpoints
- Secure headers dengan middleware
- File upload validation dan sanitization
- Role-based access control

## 🧪 Testing

```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Feature
php artisan test --testsuite=Unit

# Run with coverage
php artisan test --coverage
```

## 📈 Performance Optimization

### Caching

```bash
# Enable caching
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Database Optimization

- Gunakan database indexing untuk query yang sering digunakan
- Implementasi database query caching
- Optimasi N+1 query dengan eager loading
- Gunakan database connection pooling

### Frontend Optimization

- Asset minification dan compression
- Image optimization dengan Intervention Image
- Lazy loading untuk gambar
- CDN untuk static assets
- Browser caching headers

## 🤝 Contributing

Kami menyambut kontribusi dari komunitas! Silakan ikuti langkah berikut:

1. Fork repository ini
2. Buat branch untuk fitur baru (`git checkout -b feature/amazing-feature`)
3. Commit perubahan (`git commit -m 'Add amazing feature'`)
4. Push ke branch (`git push origin feature/amazing-feature`)
5. Buat Pull Request

### Development Guidelines

- Ikuti PSR-12 coding standards
- Tulis tests untuk fitur baru
- Update dokumentasi jika diperlukan
- Gunakan conventional commits

## 📝 Changelog

### Version 1.0.0 (2024-01-01)
- Initial release
- Complete CMS functionality
- User management with roles
- Article and category management
- SEO optimization
- Responsive design
- Google AdSense integration

## 🐛 Bug Reports & Feature Requests

Jika Anda menemukan bug atau ingin request fitur baru:

1. Cek [Issues](https://github.com/bancin/education-cms/issues) yang sudah ada
2. Buat issue baru dengan template yang sesuai
3. Berikan informasi yang detail dan langkah reproduksi

## 📄 License

Project ini menggunakan [MIT License](LICENSE). Anda bebas menggunakan, memodifikasi, dan mendistribusikan sesuai dengan ketentuan lisensi.

## 👨‍💻 Author

**Bancin**
- GitHub: [@bancin](https://github.com/bancin)
- Email: marahmerah890@gmail.com

## 🙏 Acknowledgments

- [Laravel](https://laravel.com) - The PHP Framework for Web Artisans
- [TailwindCSS](https://tailwindcss.com) - A utility-first CSS framework
- [Alpine.js](https://alpinejs.dev) - A rugged, minimal framework for composing JavaScript behavior
- [Heroicons](https://heroicons.com) - Beautiful hand-crafted SVG icons
- [Unsplash](https://unsplash.com) - Beautiful free photos

## 📞 Support

Jika Anda membutuhkan bantuan:

1. Baca dokumentasi ini dengan teliti
2. Cek [FAQ](docs/FAQ.md) untuk pertanyaan umum
3. Cari di [Issues](https://github.com/bancin/education-cms/issues)
4. Buat issue baru jika belum ada solusinya

---

⭐ **Jika project ini membantu Anda, jangan lupa berikan star di GitHub!**

**Happy Coding! 🚀**
