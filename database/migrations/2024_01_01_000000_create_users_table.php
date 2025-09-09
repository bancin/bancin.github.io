<?php

/**
 * Migration: Create Users Table
 * 
 * Migration ini membuat tabel users dengan field tambahan
 * untuk sistem CMS seperti role, avatar, bio, dan social media.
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
     * Membuat tabel users dengan field yang diperlukan untuk CMS.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            
            // Basic user information
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            
            // Additional profile information
            $table->string('username')->unique()->nullable();
            $table->string('avatar')->nullable();
            $table->text('bio')->nullable();
            $table->string('phone')->nullable();
            $table->string('website')->nullable();
            
            // Role system (akan digunakan dengan Spatie Permission)
            $table->enum('role', ['admin', 'editor', 'penulis'])->default('penulis');
            $table->boolean('is_active')->default(true);
            
            // Social media links
            $table->string('facebook')->nullable();
            $table->string('twitter')->nullable();
            $table->string('instagram')->nullable();
            $table->string('linkedin')->nullable();
            
            // SEO and metadata
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            
            // Statistics
            $table->unsignedInteger('articles_count')->default(0);
            $table->unsignedInteger('views_count')->default(0);
            
            // Timestamps
            $table->timestamp('last_login_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
            
            // Indexes untuk performa
            $table->index(['role', 'is_active']);
            $table->index('created_at');
            $table->index('last_login_at');
        });
    }

    /**
     * Reverse the migrations.
     * 
     * Drop tabel users.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};

