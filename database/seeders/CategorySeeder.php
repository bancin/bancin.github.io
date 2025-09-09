<?php

/**
 * Category Seeder
 * 
 * Seeder untuk membuat kategori-kategori default
 * yang sesuai dengan website pendidikan.
 * 
 * @package Education CMS
 */

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Membuat kategori-kategori default untuk website pendidikan
     * dengan struktur hierarki yang sesuai.
     */
    public function run(): void
    {
        $this->command->info('📂 Seeding categories...');
        
        // Kategori Utama: Tutorial
        $tutorial = Category::create([
            'name' => 'Tutorial',
            'slug' => 'tutorial',
            'description' => 'Panduan langkah demi langkah untuk mempelajari berbagai topik pendidikan dan teknologi.',
            'color' => '#3B82F6',
            'icon' => 'academic-cap',
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 1,
            'meta_title' => 'Tutorial Pembelajaran - Education CMS',
            'meta_description' => 'Kumpulan tutorial pembelajaran lengkap dengan panduan step-by-step untuk berbagai topik pendidikan.',
            'meta_keywords' => 'tutorial, panduan, pembelajaran, step by step',
        ]);
        
        $this->command->line('   ✓ Category created: ' . $tutorial->name);
        
        // Sub-kategori Tutorial
        $tutorialProgramming = Category::create([
            'name' => 'Programming',
            'slug' => 'tutorial-programming',
            'description' => 'Tutorial programming dari dasar hingga advanced untuk berbagai bahasa pemrograman.',
            'color' => '#10B981',
            'icon' => 'code',
            'parent_id' => $tutorial->id,
            'is_active' => true,
            'sort_order' => 1,
            'meta_title' => 'Tutorial Programming - Education CMS',
            'meta_description' => 'Belajar programming dari dasar dengan tutorial lengkap dan mudah dipahami.',
            'meta_keywords' => 'programming, coding, tutorial programming, belajar coding',
        ]);
        
        $tutorialDesign = Category::create([
            'name' => 'Design',
            'slug' => 'tutorial-design',
            'description' => 'Tutorial desain grafis, UI/UX, dan multimedia untuk pemula hingga mahir.',
            'color' => '#F59E0B',
            'icon' => 'color-swatch',
            'parent_id' => $tutorial->id,
            'is_active' => true,
            'sort_order' => 2,
            'meta_title' => 'Tutorial Design - Education CMS',
            'meta_description' => 'Pelajari desain grafis dan UI/UX dengan tutorial praktis dan mudah diikuti.',
            'meta_keywords' => 'design, desain grafis, UI UX, tutorial design',
        ]);
        
        // Kategori Utama: Beasiswa
        $beasiswa = Category::create([
            'name' => 'Beasiswa',
            'slug' => 'beasiswa',
            'description' => 'Informasi beasiswa dalam dan luar negeri untuk berbagai jenjang pendidikan.',
            'color' => '#EF4444',
            'icon' => 'currency-dollar',
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 2,
            'meta_title' => 'Informasi Beasiswa - Education CMS',
            'meta_description' => 'Temukan berbagai informasi beasiswa dalam dan luar negeri untuk melanjutkan pendidikan.',
            'meta_keywords' => 'beasiswa, scholarship, pendidikan, kuliah gratis',
        ]);
        
        $this->command->line('   ✓ Category created: ' . $beasiswa->name);
        
        // Sub-kategori Beasiswa
        $beasiswaDalamNegeri = Category::create([
            'name' => 'Dalam Negeri',
            'slug' => 'beasiswa-dalam-negeri',
            'description' => 'Beasiswa dari pemerintah dan swasta untuk kuliah di Indonesia.',
            'color' => '#DC2626',
            'icon' => 'home',
            'parent_id' => $beasiswa->id,
            'is_active' => true,
            'sort_order' => 1,
            'meta_title' => 'Beasiswa Dalam Negeri - Education CMS',
            'meta_description' => 'Informasi lengkap beasiswa dalam negeri dari berbagai institusi dan pemerintah.',
            'meta_keywords' => 'beasiswa dalam negeri, beasiswa indonesia, kuliah gratis indonesia',
        ]);
        
        $beasiswaLuarNegeri = Category::create([
            'name' => 'Luar Negeri',
            'slug' => 'beasiswa-luar-negeri',
            'description' => 'Beasiswa untuk kuliah di universitas luar negeri terbaik dunia.',
            'color' => '#7C3AED',
            'icon' => 'globe',
            'parent_id' => $beasiswa->id,
            'is_active' => true,
            'sort_order' => 2,
            'meta_title' => 'Beasiswa Luar Negeri - Education CMS',
            'meta_description' => 'Peluang beasiswa kuliah di luar negeri dari universitas terbaik dunia.',
            'meta_keywords' => 'beasiswa luar negeri, scholarship abroad, kuliah luar negeri',
        ]);
        
        // Kategori Utama: Matematika
        $matematika = Category::create([
            'name' => 'Matematika',
            'slug' => 'matematika',
            'description' => 'Pembelajaran matematika dari tingkat dasar hingga advanced dengan penjelasan yang mudah dipahami.',
            'color' => '#8B5CF6',
            'icon' => 'calculator',
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 3,
            'meta_title' => 'Pembelajaran Matematika - Education CMS',
            'meta_description' => 'Belajar matematika dengan mudah melalui penjelasan yang sistematis dan contoh soal lengkap.',
            'meta_keywords' => 'matematika, belajar matematika, rumus matematika, soal matematika',
        ]);
        
        $this->command->line('   ✓ Category created: ' . $matematika->name);
        
        // Sub-kategori Matematika
        $matematikaSD = Category::create([
            'name' => 'SD',
            'slug' => 'matematika-sd',
            'description' => 'Matematika untuk tingkat Sekolah Dasar dengan metode pembelajaran yang menyenangkan.',
            'color' => '#06B6D4',
            'icon' => 'star',
            'parent_id' => $matematika->id,
            'is_active' => true,
            'sort_order' => 1,
        ]);
        
        $matematikaSMP = Category::create([
            'name' => 'SMP',
            'slug' => 'matematika-smp',
            'description' => 'Matematika untuk tingkat SMP dengan penjelasan konsep yang mudah dipahami.',
            'color' => '#84CC16',
            'icon' => 'chart-bar',
            'parent_id' => $matematika->id,
            'is_active' => true,
            'sort_order' => 2,
        ]);
        
        $matematikaSMA = Category::create([
            'name' => 'SMA',
            'slug' => 'matematika-sma',
            'description' => 'Matematika tingkat SMA dan persiapan ujian masuk perguruan tinggi.',
            'color' => '#F97316',
            'icon' => 'trending-up',
            'parent_id' => $matematika->id,
            'is_active' => true,
            'sort_order' => 3,
        ]);
        
        // Kategori Utama: Sains
        $sains = Category::create([
            'name' => 'Sains',
            'slug' => 'sains',
            'description' => 'Pembelajaran sains meliputi fisika, kimia, dan biologi dengan pendekatan praktis.',
            'color' => '#14B8A6',
            'icon' => 'beaker',
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 4,
            'meta_title' => 'Pembelajaran Sains - Education CMS',
            'meta_description' => 'Eksplorasi dunia sains melalui artikel dan tutorial fisika, kimia, dan biologi.',
            'meta_keywords' => 'sains, fisika, kimia, biologi, pembelajaran sains',
        ]);
        
        $this->command->line('   ✓ Category created: ' . $sains->name);
        
        // Sub-kategori Sains
        $fisika = Category::create([
            'name' => 'Fisika',
            'slug' => 'fisika',
            'description' => 'Pembelajaran fisika dengan eksperimen dan aplikasi dalam kehidupan sehari-hari.',
            'color' => '#3B82F6',
            'icon' => 'lightning-bolt',
            'parent_id' => $sains->id,
            'is_active' => true,
            'sort_order' => 1,
        ]);
        
        $kimia = Category::create([
            'name' => 'Kimia',
            'slug' => 'kimia',
            'description' => 'Memahami reaksi kimia dan sifat-sifat materi melalui penjelasan yang sistematis.',
            'color' => '#10B981',
            'icon' => 'fire',
            'parent_id' => $sains->id,
            'is_active' => true,
            'sort_order' => 2,
        ]);
        
        $biologi = Category::create([
            'name' => 'Biologi',
            'slug' => 'biologi',
            'description' => 'Mempelajari kehidupan dan organisme hidup dengan pendekatan yang menarik.',
            'color' => '#84CC16',
            'icon' => 'leaf',
            'parent_id' => $sains->id,
            'is_active' => true,
            'sort_order' => 3,
        ]);
        
        // Kategori Utama: Bahasa
        $bahasa = Category::create([
            'name' => 'Bahasa',
            'slug' => 'bahasa',
            'description' => 'Pembelajaran bahasa Indonesia dan bahasa asing dengan metode yang efektif.',
            'color' => '#F59E0B',
            'icon' => 'chat',
            'is_active' => true,
            'is_featured' => false,
            'sort_order' => 5,
            'meta_title' => 'Pembelajaran Bahasa - Education CMS',
            'meta_description' => 'Tingkatkan kemampuan bahasa Indonesia dan bahasa asing dengan materi pembelajaran terlengkap.',
            'meta_keywords' => 'bahasa, bahasa indonesia, bahasa inggris, pembelajaran bahasa',
        ]);
        
        $this->command->line('   ✓ Category created: ' . $bahasa->name);
        
        // Sub-kategori Bahasa
        $bahasaIndonesia = Category::create([
            'name' => 'Bahasa Indonesia',
            'slug' => 'bahasa-indonesia',
            'description' => 'Menguasai bahasa Indonesia yang baik dan benar untuk berbagai keperluan.',
            'color' => '#DC2626',
            'icon' => 'flag',
            'parent_id' => $bahasa->id,
            'is_active' => true,
            'sort_order' => 1,
        ]);
        
        $bahasaInggris = Category::create([
            'name' => 'Bahasa Inggris',
            'slug' => 'bahasa-inggris',
            'description' => 'Belajar bahasa Inggris dari dasar hingga mahir dengan metode yang praktis.',
            'color' => '#2563EB',
            'icon' => 'globe-alt',
            'parent_id' => $bahasa->id,
            'is_active' => true,
            'sort_order' => 2,
        ]);
        
        // Kategori Utama: Tips & Trik
        $tips = Category::create([
            'name' => 'Tips & Trik',
            'slug' => 'tips-trik',
            'description' => 'Tips dan trik belajar efektif, produktivitas, dan pengembangan diri.',
            'color' => '#EC4899',
            'icon' => 'light-bulb',
            'is_active' => true,
            'is_featured' => false,
            'sort_order' => 6,
            'meta_title' => 'Tips & Trik Belajar - Education CMS',
            'meta_description' => 'Temukan tips dan trik belajar efektif untuk meningkatkan produktivitas dan prestasi akademik.',
            'meta_keywords' => 'tips belajar, trik belajar, belajar efektif, produktivitas',
        ]);
        
        $this->command->line('   ✓ Category created: ' . $tips->name);
        
        // Kategori Utama: Karir
        $karir = Category::create([
            'name' => 'Karir',
            'slug' => 'karir',
            'description' => 'Panduan karir, tips interview, dan pengembangan profesional.',
            'color' => '#059669',
            'icon' => 'briefcase',
            'is_active' => true,
            'is_featured' => false,
            'sort_order' => 7,
            'meta_title' => 'Panduan Karir - Education CMS',
            'meta_description' => 'Persiapkan karir impian dengan panduan lengkap dan tips dari para ahli.',
            'meta_keywords' => 'karir, pekerjaan, interview, pengembangan karir',
        ]);
        
        $this->command->line('   ✓ Category created: ' . $karir->name);
        
        $this->command->info('   📊 Total categories created: ' . Category::count());
    }
}

