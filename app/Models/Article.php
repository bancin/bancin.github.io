<?php

/**
 * Article Model
 * 
 * Model untuk tabel articles sebagai core content dari CMS
 * dengan relationship, scope, dan method yang diperlukan.
 * 
 * @package Education CMS
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Str;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use League\CommonMark\CommonMarkConverter;

class Article extends Model
{
    use HasFactory, HasSlug;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'thumbnail',
        'gallery',
        'user_id',
        'category_id',
        'status',
        'is_featured',
        'is_sticky',
        'published_at',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_image',
        'reading_time',
        'difficulty_level',
        'tags',
        'allow_comments',
        'show_ads',
        'is_premium',
        'scheduled_at',
        'expires_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'scheduled_at' => 'datetime',
            'expires_at' => 'datetime',
            'is_featured' => 'boolean',
            'is_sticky' => 'boolean',
            'allow_comments' => 'boolean',
            'show_ads' => 'boolean',
            'is_premium' => 'boolean',
            'gallery' => 'array',
            'tags' => 'array',
        ];
    }

    /**
     * Get the options for generating the slug.
     */
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    /**
     * Relationship: Article belongs to user (author)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship: Article belongs to category
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get article's featured image URL with fallback
     */
    protected function featuredImageUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->featured_image 
                ? asset('storage/' . $this->featured_image)
                : 'https://via.placeholder.com/1200x600/3B82F6/ffffff?text=' . urlencode($this->title),
        );
    }

    /**
     * Get article's thumbnail URL with fallback
     */
    protected function thumbnailUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->thumbnail 
                ? asset('storage/' . $this->thumbnail)
                : 'https://via.placeholder.com/400x300/3B82F6/ffffff?text=' . urlencode($this->title),
        );
    }

    /**
     * Get article's URL
     */
    protected function url(): Attribute
    {
        return Attribute::make(
            get: fn () => route('articles.show', $this->slug),
        );
    }

    /**
     * Get article's edit URL
     */
    protected function editUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => route('admin.articles.edit', $this->id),
        );
    }

    /**
     * Get article's excerpt with fallback
     */
    protected function excerptText(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->excerpt ?: Str::limit(strip_tags($this->content), 150),
        );
    }

    /**
     * Get article's content as HTML (from Markdown)
     */
    protected function contentHtml(): Attribute
    {
        return Attribute::make(
            get: function () {
                $converter = new CommonMarkConverter([
                    'html_input' => 'strip',
                    'allow_unsafe_links' => false,
                ]);
                
                return $converter->convert($this->content);
            },
        );
    }

    /**
     * Get article's reading time in minutes
     */
    protected function readingTimeText(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->reading_time . ' menit baca',
        );
    }

    /**
     * Get article's status badge
     */
    protected function statusBadge(): Attribute
    {
        return Attribute::make(
            get: function () {
                return match($this->status) {
                    'published' => '<span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Published</span>',
                    'draft' => '<span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded">Draft</span>',
                    'archived' => '<span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded">Archived</span>',
                    default => '<span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded">Unknown</span>',
                };
            },
        );
    }

    /**
     * Get article's difficulty level badge
     */
    protected function difficultyBadge(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->difficulty_level) return '';
                
                return match($this->difficulty_level) {
                    'beginner' => '<span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Pemula</span>',
                    'intermediate' => '<span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded">Menengah</span>',
                    'advanced' => '<span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded">Lanjutan</span>',
                    default => '',
                };
            },
        );
    }

    /**
     * Calculate and update reading time
     */
    public function calculateReadingTime(): void
    {
        $wordCount = str_word_count(strip_tags($this->content));
        $readingTime = ceil($wordCount / 200); // Assuming 200 words per minute
        
        $this->update(['reading_time' => $readingTime]);
    }

    /**
     * Increment views count
     */
    public function incrementViews(): void
    {
        $this->increment('views_count');
    }

    /**
     * Check if article is published
     */
    public function isPublished(): bool
    {
        return $this->status === 'published' && 
               $this->published_at && 
               $this->published_at->isPast();
    }

    /**
     * Check if article is scheduled
     */
    public function isScheduled(): bool
    {
        return $this->status === 'published' && 
               $this->published_at && 
               $this->published_at->isFuture();
    }

    /**
     * Check if article is expired
     */
    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    /**
     * Get related articles
     */
    public function getRelatedArticles(int $limit = 4)
    {
        return static::published()
            ->where('category_id', $this->category_id)
            ->where('id', '!=', $this->id)
            ->orderBy('views_count', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get article's breadcrumb
     */
    public function getBreadcrumb(): array
    {
        $breadcrumb = [
            ['name' => 'Beranda', 'url' => route('home')],
            ['name' => 'Artikel', 'url' => route('articles.index')],
        ];
        
        if ($this->category) {
            $breadcrumb = array_merge($breadcrumb, $this->category->getBreadcrumb());
        }
        
        $breadcrumb[] = [
            'name' => $this->title,
            'url' => $this->url,
        ];
        
        return $breadcrumb;
    }

    /**
     * Scope: Published articles only
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                    ->where('published_at', '<=', now())
                    ->where(function ($q) {
                        $q->whereNull('expires_at')
                          ->orWhere('expires_at', '>', now());
                    });
    }

    /**
     * Scope: Featured articles only
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope: Sticky articles only
     */
    public function scopeSticky($query)
    {
        return $query->where('is_sticky', true);
    }

    /**
     * Scope: Articles by category
     */
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Scope: Articles by author
     */
    public function scopeByAuthor($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope: Popular articles (by views)
     */
    public function scopePopular($query)
    {
        return $query->orderBy('views_count', 'desc');
    }

    /**
     * Scope: Recent articles
     */
    public function scopeRecent($query)
    {
        return $query->orderBy('published_at', 'desc');
    }

    /**
     * Scope: Search articles
     */
    public function scopeSearch($query, string $search)
    {
        return $query->whereFullText(['title', 'excerpt', 'content'], $search)
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%");
    }

    /**
     * Scope: Articles with tags
     */
    public function scopeWithTag($query, string $tag)
    {
        return $query->whereJsonContains('tags', $tag);
    }
}

