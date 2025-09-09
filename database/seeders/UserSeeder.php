<?php

/**
 * User Seeder
 * 
 * Seeder untuk membuat user default termasuk admin,
 * editor, dan penulis untuk testing dan development.
 * 
 * @package Education CMS
 */

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Membuat user default dengan berbagai role
     * untuk keperluan development dan testing.
     */
    public function run(): void
    {
        $this->command->info('👥 Seeding users...');
        
        // Admin User
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@educationcms.com',
            'username' => 'admin',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
            'bio' => 'Administrator sistem CMS Pendidikan. Mengelola seluruh aspek platform pembelajaran online.',
            'email_verified_at' => now(),
            'meta_title' => 'Administrator - Education CMS',
            'meta_description' => 'Profil administrator sistem CMS Pendidikan.',
        ]);
        
        $this->command->line('   ✓ Admin user created: ' . $admin->email);
        
        // Editor User
        $editor = User::create([
            'name' => 'Editor Utama',
            'email' => 'editor@educationcms.com',
            'username' => 'editor',
            'password' => Hash::make('password'),
            'role' => 'editor',
            'is_active' => true,
            'bio' => 'Editor konten yang bertanggung jawab mengelola dan mereview artikel pendidikan.',
            'email_verified_at' => now(),
            'meta_title' => 'Editor Utama - Education CMS',
            'meta_description' => 'Profil editor konten sistem CMS Pendidikan.',
        ]);
        
        $this->command->line('   ✓ Editor user created: ' . $editor->email);
        
        // Penulis Users
        $penulis1 = User::create([
            'name' => 'Dr. Sarah Wijaya',
            'email' => 'sarah@educationcms.com',
            'username' => 'sarah_wijaya',
            'password' => Hash::make('password'),
            'role' => 'penulis',
            'is_active' => true,
            'bio' => 'Dosen Matematika dengan pengalaman 15 tahun. Spesialis dalam pembelajaran matematika untuk tingkat SMA dan persiapan ujian masuk perguruan tinggi.',
            'website' => 'https://sarahwijaya.com',
            'facebook' => 'https://facebook.com/sarahwijaya',
            'twitter' => 'https://twitter.com/sarahwijaya',
            'linkedin' => 'https://linkedin.com/in/sarahwijaya',
            'email_verified_at' => now(),
            'meta_title' => 'Dr. Sarah Wijaya - Ahli Matematika',
            'meta_description' => 'Dosen Matematika berpengalaman dengan spesialisasi pembelajaran untuk SMA dan persiapan ujian.',
        ]);
        
        $this->command->line('   ✓ Penulis created: ' . $penulis1->email);
        
        $penulis2 = User::create([
            'name' => 'Prof. Ahmad Rahman',
            'email' => 'ahmad@educationcms.com',
            'username' => 'ahmad_rahman',
            'password' => Hash::make('password'),
            'role' => 'penulis',
            'is_active' => true,
            'bio' => 'Profesor Fisika dan peneliti di bidang teknologi pendidikan. Aktif menulis artikel tentang inovasi pembelajaran sains.',
            'website' => 'https://ahmadrahman.ac.id',
            'facebook' => 'https://facebook.com/prof.ahmadrahman',
            'linkedin' => 'https://linkedin.com/in/ahmadrahman',
            'email_verified_at' => now(),
            'meta_title' => 'Prof. Ahmad Rahman - Ahli Fisika',
            'meta_description' => 'Profesor Fisika dan peneliti teknologi pendidikan dengan fokus pada inovasi pembelajaran sains.',
        ]);
        
        $this->command->line('   ✓ Penulis created: ' . $penulis2->email);
        
        $penulis3 = User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti@educationcms.com',
            'username' => 'siti_nurhaliza',
            'password' => Hash::make('password'),
            'role' => 'penulis',
            'is_active' => true,
            'bio' => 'Guru Bahasa Indonesia dan konsultan pendidikan. Berpengalaman dalam pengembangan kurikulum dan metode pembelajaran bahasa.',
            'instagram' => 'https://instagram.com/sitinurhaliza_edu',
            'linkedin' => 'https://linkedin.com/in/sitinurhaliza',
            'email_verified_at' => now(),
            'meta_title' => 'Siti Nurhaliza - Ahli Bahasa Indonesia',
            'meta_description' => 'Guru Bahasa Indonesia dan konsultan pendidikan dengan keahlian pengembangan kurikulum.',
        ]);
        
        $this->command->line('   ✓ Penulis created: ' . $penulis3->email);
        
        $penulis4 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@educationcms.com',
            'username' => 'budi_santoso',
            'password' => Hash::make('password'),
            'role' => 'penulis',
            'is_active' => true,
            'bio' => 'Praktisi IT dan trainer programming. Spesialis dalam pengembangan web dan mobile app. Aktif berbagi tutorial programming.',
            'website' => 'https://budisantoso.dev',
            'twitter' => 'https://twitter.com/budisantoso_dev',
            'linkedin' => 'https://linkedin.com/in/budisantoso',
            'email_verified_at' => now(),
            'meta_title' => 'Budi Santoso - Developer & Trainer',
            'meta_description' => 'Praktisi IT dan trainer programming dengan spesialisasi web dan mobile development.',
        ]);
        
        $this->command->line('   ✓ Penulis created: ' . $penulis4->email);
        
        // Test User (untuk development)
        if (app()->environment('local')) {
            $testUser = User::create([
                'name' => 'Test User',
                'email' => 'test@example.com',
                'username' => 'testuser',
                'password' => Hash::make('password'),
                'role' => 'penulis',
                'is_active' => true,
                'bio' => 'User untuk testing dan development.',
                'email_verified_at' => now(),
            ]);
            
            $this->command->line('   ✓ Test user created: ' . $testUser->email);
        }
        
        $this->command->info('   📊 Total users created: ' . User::count());
    }
}

