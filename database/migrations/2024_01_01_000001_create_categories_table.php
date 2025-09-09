<?php

/**
 * Migration: Create Categories Table
 * 
 * Migration ini membuat tabel categories untuk mengorganisir
 * artikel berdasarkan kategori seperti Tutorial, Beasiswa, dll.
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
     * Membuat tabel categories dengan field yang diperlukan.
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            
            // Basic category information
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('color', 7)->default('#3B82F6'); // Hex color code
            $table->string('icon')->nullable(); // Heroicon name
            
            // Category image/thumbnail
            $table->string('image')->nullable();
            $table->string('thumbnail')->nullable();
            
            // Hierarchy support (untuk sub-kategori)
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            
            // SEO fields
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();
            
            // Status and visibility
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            
            // Statistics
            $table->unsignedInteger('articles_count')->default(0);
            $table->unsignedInteger('views_count')->default(0);
            
            // Timestamps
            $table->timestamps();
            
            // Foreign key constraint
            $table->foreign('parent_id')->references('id')->on('categories')->onDelete('set null');
            
            // Indexes untuk performa
            $table->index(['is_active', 'is_featured']);
            $table->index('sort_order');
            $table->index('parent_id');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     * 
     * Drop tabel categories.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};

