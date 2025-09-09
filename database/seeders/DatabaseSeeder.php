<?php

/**
 * Database Seeder
 * 
 * Seeder utama yang menjalankan semua seeder lainnya.
 * Digunakan untuk mengisi database dengan data awal.
 * 
 * @package Education CMS
 */

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * 
     * Menjalankan semua seeder dalam urutan yang benar
     * untuk menghindari foreign key constraint errors.
     */
    public function run(): void
    {
        $this->command->info('🌱 Starting database seeding...');
        
        // Seeder untuk data master
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            ArticleSeeder::class,
        ]);
        
        $this->command->info('✅ Database seeding completed successfully!');
        $this->command->newLine();
        
        // Tampilkan summary
        $this->showSeedingSummary();
    }
    
    /**
     * Show seeding summary
     */
    private function showSeedingSummary(): void
    {
        $this->command->info('📊 SEEDING SUMMARY:');
        $this->command->line('   Users: ' . \App\Models\User::count());
        $this->command->line('   Categories: ' . \App\Models\Category::count());
        $this->command->line('   Articles: ' . \App\Models\Article::count());
        $this->command->newLine();
        
        // Show admin credentials
        $admin = \App\Models\User::where('role', 'admin')->first();
        if ($admin) {
            $this->command->info('🔑 ADMIN CREDENTIALS:');
            $this->command->line('   Email: ' . $admin->email);
            $this->command->line('   Password: password');
            $this->command->newLine();
        }
        
        $this->command->info('🚀 Your CMS is ready to use!');
        $this->command->info('   Frontend: ' . config('app.url'));
        $this->command->info('   Admin Panel: ' . config('app.url') . '/admin');
    }
}

