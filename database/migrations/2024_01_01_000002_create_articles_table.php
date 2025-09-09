<?php

/**
 * Migration: Create Articles Table
 * 
 * Migration ini membuat tabel articles sebagai core content
 * dari CMS dengan field lengkap untuk SEO, media, dan metadata.
 * 
 * @package Education CMS
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Membuat tabel articles dengan field yang diperlukan.
     */
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            
            // Basic article information
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->longText('content');
            
            // Media fields
            $table->string('featured_image')->nullable();
            $table->string('thumbnail')->nullable();
            $table->json('gallery')->nullable(); // Array of images
            
            // Relationships
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            
            // Status and publishing
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_sticky')->default(false); // Pinned articles
            $table->timestamp('published_at')->nullable();
            
            // SEO fields
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->string('og_image')->nullable(); // Open Graph image
            
            // Content metadata
            $table->unsignedInteger('reading_time')->default(0); // in minutes
            $table->enum('difficulty_level', ['beginner', 'intermediate', 'advanced'])->nullable();
            $table->json('tags')->nullable(); // Array of tags
            
            // Statistics
            $table->unsignedInteger('views_count')->default(0);
            $table->unsignedInteger('likes_count')->default(0);
            $table->unsignedInteger('shares_count')->default(0);
            $table->unsignedInteger('comments_count')->default(0);
            
            // Content settings
            $table->boolean('allow_comments')->default(true);
            $table->boolean('show_ads')->default(true);
            $table->boolean('is_premium')->default(false);
            
            // Scheduling
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            
            // Timestamps
            $table->timestamps();
            
            // Indexes untuk performa
            $table->index(['status', 'published_at']);
            $table->index(['category_id', 'status']);
            $table->index(['user_id', 'status']);
            $table->index(['is_featured', 'status']);
            $table->index(['is_sticky', 'status']);
            $table->index('views_count');
            $table->index('created_at');
            $table->index('published_at');
            
            // Full-text search index
            $table->fullText(['title', 'excerpt', 'content']);
        });
    }

    /**
     * Reverse the migrations.
     * 
     * Drop tabel articles.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};

