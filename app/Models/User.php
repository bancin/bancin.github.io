<?php

/**
 * User Model
 * 
 * Model untuk tabel users dengan relationship dan method
 * yang diperlukan untuk sistem CMS pendidikan.
 * 
 * @package Education CMS
 */

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'username',
        'avatar',
        'bio',
        'phone',
        'website',
        'role',
        'is_active',
        'facebook',
        'twitter',
        'instagram',
        'linkedin',
        'meta_title',
        'meta_description',
        'last_login_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Relationship: User has many articles
     */
    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    /**
     * Relationship: User's published articles
     */
    public function publishedArticles(): HasMany
    {
        return $this->articles()->where('status', 'published');
    }

    /**
     * Get user's full name with fallback to username
     */
    protected function displayName(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->name ?: $this->username ?: 'User #' . $this->id,
        );
    }

    /**
     * Get user's avatar URL with fallback to default
     */
    protected function avatarUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->avatar 
                ? asset('storage/' . $this->avatar)
                : 'https://ui-avatars.com/api/?name=' . urlencode($this->display_name) . '&color=7F9CF5&background=EBF4FF',
        );
    }

    /**
     * Get user's profile URL
     */
    protected function profileUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => route('profile.show', $this->username ?: $this->id),
        );
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is editor
     */
    public function isEditor(): bool
    {
        return $this->role === 'editor';
    }

    /**
     * Check if user is penulis (author)
     */
    public function isPenulis(): bool
    {
        return $this->role === 'penulis';
    }

    /**
     * Check if user can edit article
     */
    public function canEdit(Article $article): bool
    {
        // Admin dan editor bisa edit semua artikel
        if ($this->isAdmin() || $this->isEditor()) {
            return true;
        }

        // Penulis hanya bisa edit artikel sendiri
        return $this->id === $article->user_id;
    }

    /**
     * Check if user can delete article
     */
    public function canDelete(Article $article): bool
    {
        // Admin bisa delete semua artikel
        if ($this->isAdmin()) {
            return true;
        }

        // Editor bisa delete artikel yang bukan milik admin
        if ($this->isEditor() && !$article->user->isAdmin()) {
            return true;
        }

        // Penulis hanya bisa delete artikel sendiri yang masih draft
        return $this->id === $article->user_id && $article->status === 'draft';
    }

    /**
     * Check if user can publish article
     */
    public function canPublish(): bool
    {
        return $this->isAdmin() || $this->isEditor();
    }

    /**
     * Get user's social media links
     */
    public function getSocialLinks(): array
    {
        return array_filter([
            'facebook' => $this->facebook,
            'twitter' => $this->twitter,
            'instagram' => $this->instagram,
            'linkedin' => $this->linkedin,
        ]);
    }

    /**
     * Update user's article count
     */
    public function updateArticlesCount(): void
    {
        $this->update([
            'articles_count' => $this->publishedArticles()->count()
        ]);
    }

    /**
     * Scope: Active users only
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Users by role
     */
    public function scopeByRole($query, string $role)
    {
        return $query->where('role', $role);
    }

    /**
     * Scope: Users with articles
     */
    public function scopeWithArticles($query)
    {
        return $query->has('articles');
    }
}

