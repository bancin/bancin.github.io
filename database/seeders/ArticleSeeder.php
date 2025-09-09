<?php

/**
 * Article Seeder
 * 
 * Seeder untuk membuat artikel-artikel dummy dengan konten
 * yang relevan untuk website pendidikan.
 * 
 * @package Education CMS
 */

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\User;
use App\Models\Category;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Membuat artikel-artikel dummy dengan konten yang relevan
     * untuk berbagai kategori pendidikan.
     */
    public function run(): void
    {
        $this->command->info('📝 Seeding articles...');
        
        // Get users and categories
        $users = User::where('role', '!=', 'admin')->get();
        $categories = Category::all();
        
        if ($users->isEmpty() || $categories->isEmpty()) {
            $this->command->error('Users or categories not found. Please run UserSeeder and CategorySeeder first.');
            return;
        }
        
        // Create featured articles first
        $this->createFeaturedArticles($users, $categories);
        
        // Create regular articles using factory
        $this->createRegularArticles();
        
        // Create some draft articles
        $this->createDraftArticles($users, $categories);
        
        // Update article counts for categories
        $this->updateCategoryCounts();
        
        $this->command->info('   📊 Total articles created: ' . Article::count());
    }
    
    /**
     * Create featured articles with specific content
     */
    private function createFeaturedArticles($users, $categories): void
    {
        $featuredArticles = [
            [
                'title' => 'Panduan Lengkap Belajar Programming untuk Pemula',
                'category' => 'tutorial-programming',
                'content' => $this->getProgrammingContent(),
                'tags' => ['programming', 'pemula', 'tutorial', 'coding', 'web development'],
                'difficulty' => 'beginner',
            ],
            [
                'title' => 'Tips Mendapatkan Beasiswa Luar Negeri 2024',
                'category' => 'beasiswa-luar-negeri',
                'content' => $this->getScholarshipContent(),
                'tags' => ['beasiswa', 'luar negeri', 'scholarship', 'tips', 'kuliah'],
                'difficulty' => 'intermediate',
            ],
            [
                'title' => 'Menguasai Matematika SMA: Fungsi dan Grafik',
                'category' => 'matematika-sma',
                'content' => $this->getMathContent(),
                'tags' => ['matematika', 'SMA', 'fungsi', 'grafik', 'aljabar'],
                'difficulty' => 'intermediate',
            ],
            [
                'title' => 'Eksperimen Fisika Sederhana di Rumah',
                'category' => 'fisika',
                'content' => $this->getPhysicsContent(),
                'tags' => ['fisika', 'eksperimen', 'praktikum', 'sains', 'rumah'],
                'difficulty' => 'beginner',
            ],
            [
                'title' => 'Strategi Belajar Efektif untuk Siswa Modern',
                'category' => 'tips-trik',
                'content' => $this->getStudyTipsContent(),
                'tags' => ['tips belajar', 'strategi', 'efektif', 'produktivitas', 'siswa'],
                'difficulty' => 'beginner',
            ],
        ];
        
        foreach ($featuredArticles as $articleData) {
            $category = Category::where('slug', $articleData['category'])->first();
            if (!$category) continue;
            
            $user = $users->random();
            
            $article = Article::create([
                'title' => $articleData['title'],
                'slug' => \Illuminate\Support\Str::slug($articleData['title']),
                'excerpt' => $this->generateExcerpt($articleData['content']),
                'content' => $articleData['content'],
                'user_id' => $user->id,
                'category_id' => $category->id,
                'status' => 'published',
                'is_featured' => true,
                'published_at' => now()->subDays(rand(1, 30)),
                'meta_title' => $articleData['title'] . ' - Education CMS',
                'meta_description' => $this->generateExcerpt($articleData['content']),
                'meta_keywords' => implode(',', $articleData['tags']),
                'difficulty_level' => $articleData['difficulty'],
                'tags' => $articleData['tags'],
                'views_count' => rand(500, 2000),
                'likes_count' => rand(50, 200),
                'shares_count' => rand(10, 50),
                'allow_comments' => true,
                'show_ads' => true,
            ]);
            
            $article->calculateReadingTime();
            
            $this->command->line('   ✓ Featured article created: ' . $article->title);
        }
    }
    
    /**
     * Create regular articles using factory
     */
    private function createRegularArticles(): void
    {
        // Create 50 published articles
        Article::factory()
            ->count(50)
            ->published()
            ->create();
            
        // Create 10 popular articles
        Article::factory()
            ->count(10)
            ->published()
            ->popular()
            ->create();
            
        // Create 5 sticky articles
        Article::factory()
            ->count(5)
            ->published()
            ->sticky()
            ->create();
            
        $this->command->line('   ✓ Regular articles created using factory');
    }
    
    /**
     * Create draft articles
     */
    private function createDraftArticles($users, $categories): void
    {
        Article::factory()
            ->count(15)
            ->draft()
            ->create();
            
        $this->command->line('   ✓ Draft articles created');
    }
    
    /**
     * Update category article counts
     */
    private function updateCategoryCounts(): void
    {
        Category::all()->each(function ($category) {
            $category->updateArticlesCount();
        });
        
        $this->command->line('   ✓ Category article counts updated');
    }
    
    /**
     * Generate excerpt from content
     */
    private function generateExcerpt(string $content): string
    {
        $text = strip_tags($content);
        return \Illuminate\Support\Str::limit($text, 150);
    }
    
    /**
     * Get programming tutorial content
     */
    private function getProgrammingContent(): string
    {
        return "## Mengapa Belajar Programming?

Programming atau pemrograman adalah keterampilan yang sangat berharga di era digital ini. Dengan menguasai programming, Anda dapat:

- Membuat website dan aplikasi mobile
- Mengotomatisasi tugas-tugas repetitif
- Menganalisis data untuk mengambil keputusan bisnis
- Berkarir di industri teknologi yang terus berkembang

## Bahasa Programming untuk Pemula

### 1. Python
Python adalah bahasa yang sangat ramah untuk pemula karena sintaksnya yang sederhana dan mudah dibaca.

```python
# Contoh program Python sederhana
def sapa_pengguna(nama):
    return f\"Halo, {nama}! Selamat datang di dunia programming!\"

print(sapa_pengguna(\"Budi\"))
```

### 2. JavaScript
JavaScript adalah bahasa yang wajib dikuasai untuk web development.

```javascript
// Contoh JavaScript untuk web
function hitungLuas(panjang, lebar) {
    return panjang * lebar;
}

console.log(hitungLuas(10, 5)); // Output: 50
```

## Langkah-langkah Belajar Programming

1. **Pilih Bahasa Programming**: Mulai dengan satu bahasa terlebih dahulu
2. **Pelajari Konsep Dasar**: Variabel, fungsi, loop, dan kondisi
3. **Praktik Coding**: Buat project kecil untuk mengasah kemampuan
4. **Join Komunitas**: Bergabung dengan komunitas programmer untuk belajar bersama
5. **Buat Portfolio**: Kumpulkan project-project yang telah dibuat

## Tips Sukses Belajar Programming

> **Konsistensi adalah kunci!** Lebih baik coding 30 menit setiap hari daripada 5 jam sekali seminggu.

- Jangan takut membuat error - error adalah bagian dari proses belajar
- Gunakan Google dan Stack Overflow untuk mencari solusi
- Baca kode orang lain untuk mempelajari best practices
- Ikuti tutorial online dan kursus programming

## Kesimpulan

Programming bukanlah hal yang sulit jika dipelajari dengan metode yang tepat. Mulai dari sekarang, pilih bahasa programming yang ingin dipelajari dan mulai coding!";
    }
    
    /**
     * Get scholarship guide content
     */
    private function getScholarshipContent(): string
    {
        return "## Mengapa Beasiswa Luar Negeri?

Kuliah di luar negeri memberikan pengalaman yang tak ternilai:

- Kualitas pendidikan yang tinggi
- Exposure terhadap budaya internasional
- Networking global
- Peluang karir yang lebih luas

## Jenis-jenis Beasiswa Luar Negeri

### 1. Beasiswa Pemerintah
- **Chevening (UK)**: Untuk program Master
- **DAAD (Germany)**: Berbagai program studi
- **Australia Awards**: Program S2 dan S3
- **Fulbright (USA)**: Program pertukaran pendidikan

### 2. Beasiswa Universitas
Banyak universitas top dunia menawarkan beasiswa merit-based dan need-based.

### 3. Beasiswa Organisasi
- Gates Cambridge Scholarship
- Rhodes Scholarship
- Erasmus Mundus

## Persiapan Mendapatkan Beasiswa

### 1. Academic Excellence
- IPK minimal 3.5 (skala 4.0)
- Prestasi akademik yang konsisten
- Sertifikat kursus dan pelatihan relevan

### 2. Kemampuan Bahasa
- **IELTS**: Minimal 6.5-7.0
- **TOEFL**: Minimal 90-100
- **GRE/GMAT**: Untuk program tertentu

### 3. Dokumen Pendukung
- **Personal Statement**: Ceritakan motivasi dan tujuan Anda
- **Letter of Recommendation**: Dari dosen atau atasan
- **CV/Resume**: Highlight pengalaman dan prestasi
- **Research Proposal**: Untuk program riset

## Timeline Persiapan

### 12-18 Bulan Sebelum
- Riset universitas dan program studi
- Mulai persiapan tes bahasa
- Kumpulkan dokumen akademik

### 6-12 Bulan Sebelum
- Ambil tes IELTS/TOEFL
- Minta surat rekomendasi
- Tulis personal statement

### 3-6 Bulan Sebelum
- Submit aplikasi beasiswa
- Persiapan interview
- Urus dokumen visa

## Tips Sukses Interview Beasiswa

1. **Kenali Program**: Pelajari detail program dan universitas
2. **Latihan Mock Interview**: Berlatih dengan teman atau mentor
3. **Prepare Questions**: Siapkan pertanyaan untuk interviewer
4. **Be Authentic**: Tunjukkan kepribadian asli Anda
5. **Follow Up**: Kirim thank you email setelah interview

## Kesimpulan

Mendapatkan beasiswa luar negeri membutuhkan persiapan yang matang dan konsisten. Mulai persiapan dari sekarang dan jangan menyerah!";
    }
    
    /**
     * Get mathematics content
     */
    private function getMathContent(): string
    {
        return "## Pengertian Fungsi

Fungsi adalah relasi khusus yang menghubungkan setiap elemen di domain dengan tepat satu elemen di kodomain.

**Notasi Fungsi**: f(x) = y

Dimana:
- f = nama fungsi
- x = variabel bebas (input)
- y = variabel terikat (output)

## Jenis-jenis Fungsi

### 1. Fungsi Linear
Fungsi dengan bentuk f(x) = ax + b

**Contoh**: f(x) = 2x + 3

Karakteristik:
- Grafiknya berupa garis lurus
- Memiliki gradien tetap

### 2. Fungsi Kuadrat
Fungsi dengan bentuk f(x) = ax² + bx + c

**Contoh**: f(x) = x² - 4x + 3

Karakteristik:
- Grafiknya berupa parabola
- Memiliki titik puncak (vertex)

### 3. Fungsi Eksponen
Fungsi dengan bentuk f(x) = aˣ

**Contoh**: f(x) = 2ˣ

## Cara Menggambar Grafik Fungsi

### Langkah 1: Buat Tabel Nilai
Pilih beberapa nilai x dan hitung nilai f(x) yang bersesuaian.

### Langkah 2: Plot Titik-titik
Gambar titik-titik (x, f(x)) pada bidang koordinat.

### Langkah 3: Hubungkan Titik
Hubungkan titik-titik tersebut sesuai dengan jenis fungsinya.

## Contoh Soal dan Pembahasan

**Soal**: Gambarlah grafik fungsi f(x) = x² - 2x - 3

**Pembahasan**:
1. Buat tabel nilai:
   - x = -2, f(-2) = 4 + 4 - 3 = 5
   - x = -1, f(-1) = 1 + 2 - 3 = 0
   - x = 0, f(0) = 0 - 0 - 3 = -3
   - x = 1, f(1) = 1 - 2 - 3 = -4
   - x = 2, f(2) = 4 - 4 - 3 = -3
   - x = 3, f(3) = 9 - 6 - 3 = 0

2. Titik puncak: x = -b/2a = 2/2 = 1, f(1) = -4

3. Grafik berupa parabola terbuka ke atas dengan vertex (1, -4)

## Aplikasi Fungsi dalam Kehidupan

1. **Ekonomi**: Fungsi permintaan dan penawaran
2. **Fisika**: Fungsi gerak dan kecepatan
3. **Biologi**: Fungsi pertumbuhan populasi
4. **Teknologi**: Algoritma dan pemrograman

## Tips Menguasai Fungsi

- Pahami definisi dan konsep dasar
- Latihan menggambar grafik secara manual
- Gunakan aplikasi graphing calculator untuk verifikasi
- Kerjakan banyak soal dengan variasi yang berbeda

## Kesimpulan

Fungsi adalah konsep fundamental dalam matematika yang memiliki aplikasi luas. Dengan memahami jenis-jenis fungsi dan cara menggambar grafiknya, Anda akan lebih mudah memahami konsep matematika yang lebih advanced.";
    }
    
    /**
     * Get physics experiment content
     */
    private function getPhysicsContent(): string
    {
        return "## Mengapa Eksperimen Fisika Penting?

Eksperimen fisika membantu kita memahami konsep-konsep abstrak melalui pengamatan langsung. Dengan melakukan eksperimen di rumah, kita dapat:

- Membuktikan teori fisika secara praktis
- Mengembangkan kemampuan observasi
- Meningkatkan pemahaman konsep
- Menumbuhkan rasa ingin tahu terhadap sains

## Eksperimen 1: Hukum Archimedes

### Alat dan Bahan:
- Gelas bening
- Air
- Telur mentah
- Garam dapur

### Langkah Percobaan:
1. Isi gelas dengan air biasa
2. Masukkan telur ke dalam air - telur akan tenggelam
3. Tambahkan garam sedikit demi sedikit sambil diaduk
4. Amati perubahan yang terjadi pada telur

### Penjelasan:
Telur akan mengapung ketika densitas air garam menjadi lebih besar dari densitas telur. Ini membuktikan Hukum Archimedes tentang gaya apung.

## Eksperimen 2: Hukum Newton I (Inersia)

### Alat dan Bahan:
- Gelas
- Kertas
- Koin

### Langkah Percobaan:
1. Letakkan kertas di atas gelas
2. Letakkan koin di atas kertas
3. Tarik kertas dengan cepat dan tiba-tiba
4. Amati apa yang terjadi pada koin

### Penjelasan:
Koin akan jatuh ke dalam gelas karena sifat inersia - benda cenderung mempertahankan keadaan diamnya.

## Eksperimen 3: Elektrostatik Sederhana

### Alat dan Bahan:
- Balon
- Rambut kering
- Potongan kertas kecil

### Langkah Percobaan:
1. Gosokkan balon ke rambut kering selama 30 detik
2. Dekatkan balon ke potongan kertas kecil
3. Amati apa yang terjadi

### Penjelasan:
Kertas akan tertarik ke balon karena muatan listrik statis yang terbentuk akibat gesekan.

## Eksperimen 4: Resonansi Suara

### Alat dan Bahan:
- 2 gelas identik
- Air
- Sendok

### Langkah Percobaan:
1. Isi kedua gelas dengan air dalam jumlah yang sama
2. Ketuk salah satu gelas dengan sendok
3. Amati gelas yang lain
4. Ulangi dengan jumlah air yang berbeda

### Penjelasan:
Gelas dengan jumlah air yang sama akan bergetar (resonansi) ketika gelas lainnya diketuk.

## Eksperimen 5: Pembiasan Cahaya

### Alat dan Bahan:
- Gelas bening
- Air
- Pensil atau sedotan
- Senter (opsional)

### Langkah Percobaan:
1. Isi gelas dengan air
2. Masukkan pensil ke dalam air
3. Amati pensil dari samping
4. Bandingkan dengan pensil di udara

### Penjelasan:
Pensil akan terlihat \"patah\" karena pembiasan cahaya saat melewati medium yang berbeda (udara dan air).

## Tips Keselamatan

⚠️ **Selalu prioritaskan keselamatan:**
- Gunakan alat dengan hati-hati
- Minta bantuan orang dewasa jika diperlukan
- Jangan gunakan bahan kimia berbahaya
- Bersihkan area kerja setelah eksperimen

## Dokumentasi Eksperimen

1. **Catat Hasil**: Tulis pengamatan dengan detail
2. **Foto/Video**: Dokumentasikan proses dan hasil
3. **Analisis**: Hubungkan hasil dengan teori fisika
4. **Refleksi**: Apa yang dipelajari dari eksperimen?

## Kesimpulan

Eksperimen fisika sederhana di rumah dapat membantu memahami konsep-konsep fisika dengan lebih baik. Yang terpenting adalah rasa ingin tahu dan ketelitian dalam mengamati fenomena alam di sekitar kita.";
    }
    
    /**
     * Get study tips content
     */
    private function getStudyTipsContent(): string
    {
        return "## Era Digital dan Tantangan Belajar Modern

Siswa modern menghadapi tantangan unik dalam belajar:
- Distraksi dari media sosial dan gadget
- Overload informasi dari internet
- Tekanan akademik yang tinggi
- Persaingan global yang ketat

Namun, era digital juga memberikan peluang besar untuk belajar lebih efektif dengan strategi yang tepat.

## Strategi Belajar Efektif

### 1. Teknik Pomodoro
Bagi waktu belajar menjadi interval 25 menit dengan istirahat 5 menit.

**Cara Penerapan:**
- Set timer 25 menit untuk fokus belajar
- Istirahat 5 menit setelah selesai
- Setelah 4 siklus, istirahat panjang 15-30 menit

**Manfaat:**
- Meningkatkan konsentrasi
- Mencegah kelelahan mental
- Membuat belajar lebih terstruktur

### 2. Active Recall
Aktif mengingat informasi tanpa melihat catatan.

**Teknik:**
- Baca materi, tutup buku, coba ingat kembali
- Buat pertanyaan dan jawab sendiri
- Gunakan flashcard untuk konsep penting
- Jelaskan materi kepada orang lain

### 3. Spaced Repetition
Mengulang materi dengan interval waktu yang semakin panjang.

**Jadwal Ideal:**
- Hari 1: Pelajari materi baru
- Hari 3: Review pertama
- Hari 7: Review kedua
- Hari 21: Review ketiga
- Hari 60: Review final

## Optimalisasi Lingkungan Belajar

### Ruang Belajar Ideal
- **Pencahayaan**: Cukup terang, hindari silau
- **Suhu**: Sejuk dan nyaman (20-22°C)
- **Kebisingan**: Minimal, gunakan earphone jika perlu
- **Organisasi**: Meja bersih dan teratur

### Digital Detox
- Matikan notifikasi saat belajar
- Gunakan aplikasi website blocker
- Simpan HP di tempat yang tidak mudah dijangkau
- Tentukan waktu khusus untuk media sosial

## Teknik Mencatat yang Efektif

### 1. Cornell Note-Taking System
Bagi halaman menjadi 3 bagian:
- **Notes**: Catatan utama (70%)
- **Cues**: Kata kunci dan pertanyaan (30%)
- **Summary**: Ringkasan di bagian bawah

### 2. Mind Mapping
- Mulai dari konsep utama di tengah
- Buat cabang untuk sub-topik
- Gunakan warna dan gambar
- Hubungkan konsep yang berkaitan

### 3. Outline Method
- Gunakan hierarki (I, A, 1, a)
- Mulai dari poin utama ke detail
- Mudah untuk review dan revisi

## Manajemen Waktu untuk Siswa

### Prioritas Matrix (Eisenhower)
1. **Urgent + Important**: Kerjakan segera
2. **Important + Not Urgent**: Jadwalkan
3. **Urgent + Not Important**: Delegasikan
4. **Not Urgent + Not Important**: Eliminasi

### Time Blocking
- Buat jadwal harian yang detail
- Alokasikan waktu untuk setiap mata pelajaran
- Sisakan buffer time untuk hal tak terduga
- Review dan adjust jadwal secara berkala

## Strategi Menghadapi Ujian

### Persiapan Jangka Panjang
- Mulai belajar 2-3 minggu sebelum ujian
- Buat jadwal review untuk setiap mata pelajaran
- Identifikasi topik yang sulit dan fokus lebih
- Latihan soal-soal tahun sebelumnya

### Hari H Ujian
- Sarapan yang bergizi
- Datang lebih awal ke lokasi ujian
- Baca instruksi dengan teliti
- Mulai dari soal yang mudah
- Manajemen waktu dengan baik

## Menjaga Kesehatan Mental

### Work-Life Balance
- Tentukan batas waktu belajar
- Luangkan waktu untuk hobi dan relaksasi
- Jaga hubungan sosial dengan teman dan keluarga
- Olahraga teratur minimal 30 menit/hari

### Mengatasi Stress Akademik
- **Breathing Exercise**: Tarik napas dalam 4 detik, tahan 4 detik, buang 4 detik
- **Progressive Muscle Relaxation**: Tegang dan rilekskan otot secara bertahap
- **Mindfulness**: Fokus pada saat ini, jangan terlalu khawatir masa depan
- **Positive Self-Talk**: Ganti pikiran negatif dengan yang positif

## Memanfaatkan Teknologi untuk Belajar

### Aplikasi Produktivitas
- **Notion**: Untuk note-taking dan organisasi
- **Anki**: Untuk spaced repetition
- **Forest**: Untuk fokus dan menghindari distraksi
- **Khan Academy**: Untuk pembelajaran online

### Platform Belajar Online
- Coursera dan edX untuk kursus universitas
- YouTube untuk tutorial visual
- Quizlet untuk flashcard
- Duolingo untuk bahasa asing

## Kesimpulan

Belajar efektif di era modern membutuhkan kombinasi strategi tradisional dan pemanfaatan teknologi. Yang terpenting adalah konsistensi, disiplin, dan kemampuan untuk beradaptasi dengan metode yang paling cocok untuk diri sendiri.

> **Remember**: \"Success is not final, failure is not fatal: it is the courage to continue that counts.\" - Winston Churchill";
    }
}
