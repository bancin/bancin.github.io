<?php

/**
 * Category Model
 * 
 * Model untuk tabel categories dengan relationship dan method
 * yang diperlukan untuk mengorganisir artikel berdasarkan kategori.
 * 
 * @package Education CMS
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Category extends Model
{
    use HasFactory, HasSlug;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'color',
        'icon',
        'image',
        'thumbnail',
        'parent_id',
        'sort_order',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'is_active',
        'is_featured',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    /**
     * Get the options for generating the slug.
     */
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    /**
     * Relationship: Category has many articles
     */
    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    /**
     * Relationship: Category's published articles
     */
    public function publishedArticles(): HasMany
    {
        return $this->articles()->where('status', 'published');
    }

    /**
     * Relationship: Parent category (for sub-categories)
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    /**
     * Relationship: Child categories (sub-categories)
     */
    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    /**
     * Get category's image URL with fallback
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->image 
                ? asset('storage/' . $this->image)
                : 'https://via.placeholder.com/600x400/'. str_replace('#', '', $this->color) .'/ffffff?text=' . urlencode($this->name),
        );
    }

    /**
     * Get category's thumbnail URL with fallback
     */
    protected function thumbnailUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->thumbnail 
                ? asset('storage/' . $this->thumbnail)
                : 'https://via.placeholder.com/300x200/'. str_replace('#', '', $this->color) .'/ffffff?text=' . urlencode($this->name),
        );
    }

    /**
     * Get category's URL
     */
    protected function url(): Attribute
    {
        return Attribute::make(
            get: fn () => route('categories.show', $this->slug),
        );
    }

    /**
     * Get category's full name with parent
     */
    protected function fullName(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->parent 
                ? $this->parent->name . ' > ' . $this->name
                : $this->name,
        );
    }

    /**
     * Get category's breadcrumb
     */
    public function getBreadcrumb(): array
    {
        $breadcrumb = [];
        
        if ($this->parent) {
            $breadcrumb = $this->parent->getBreadcrumb();
        }
        
        $breadcrumb[] = [
            'name' => $this->name,
            'url' => $this->url,
        ];
        
        return $breadcrumb;
    }

    /**
     * Update category's article count
     */
    public function updateArticlesCount(): void
    {
        $this->update([
            'articles_count' => $this->publishedArticles()->count()
        ]);
    }

    /**
     * Get popular articles in this category
     */
    public function getPopularArticles(int $limit = 5)
    {
        return $this->publishedArticles()
            ->orderBy('views_count', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get recent articles in this category
     */
    public function getRecentArticles(int $limit = 5)
    {
        return $this->publishedArticles()
            ->orderBy('published_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Scope: Active categories only
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Featured categories only
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope: Parent categories only (no sub-categories)
     */
    public function scopeParents($query)
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Scope: Sub-categories only
     */
    public function scopeChildren($query)
    {
        return $query->whereNotNull('parent_id');
    }

    /**
     * Scope: Categories with articles
     */
    public function scopeWithArticles($query)
    {
        return $query->has('publishedArticles');
    }

    /**
     * Scope: Order by sort order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /**
     * Get category statistics
     */
    public function getStats(): array
    {
        return [
            'total_articles' => $this->articles()->count(),
            'published_articles' => $this->publishedArticles()->count(),
            'draft_articles' => $this->articles()->where('status', 'draft')->count(),
            'total_views' => $this->publishedArticles()->sum('views_count'),
            'avg_views' => $this->publishedArticles()->avg('views_count') ?: 0,
        ];
    }
}

