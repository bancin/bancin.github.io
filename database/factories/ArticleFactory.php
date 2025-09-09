<?php

/**
 * Article Factory
 * 
 * Factory untuk generate artikel dummy menggunakan Faker.
 * Digunakan untuk testing dan development.
 * 
 * @package Education CMS
 */

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Category;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->sentence(rand(4, 8));
        $content = $this->generateEducationalContent();
        $publishedAt = $this->faker->dateTimeBetween('-6 months', 'now');
        
        return [
            'title' => $title,
            'slug' => \Illuminate\Support\Str::slug($title),
            'excerpt' => $this->faker->paragraph(2),
            'content' => $content,
            'user_id' => User::where('role', '!=', 'admin')->inRandomOrder()->first()?->id ?? User::factory(),
            'category_id' => Category::inRandomOrder()->first()?->id ?? Category::factory(),
            'status' => $this->faker->randomElement(['published', 'published', 'published', 'draft']), // 75% published
            'is_featured' => $this->faker->boolean(20), // 20% featured
            'is_sticky' => $this->faker->boolean(5), // 5% sticky
            'published_at' => $publishedAt,
            'meta_title' => $title . ' - Education CMS',
            'meta_description' => $this->faker->paragraph(1),
            'meta_keywords' => implode(',', $this->faker->words(5)),
            'reading_time' => rand(3, 15),
            'difficulty_level' => $this->faker->randomElement(['beginner', 'intermediate', 'advanced']),
            'tags' => $this->generateTags(),
            'views_count' => $this->faker->numberBetween(10, 5000),
            'likes_count' => $this->faker->numberBetween(0, 500),
            'shares_count' => $this->faker->numberBetween(0, 100),
            'allow_comments' => $this->faker->boolean(90), // 90% allow comments
            'show_ads' => $this->faker->boolean(80), // 80% show ads
            'is_premium' => $this->faker->boolean(10), // 10% premium
            'created_at' => $publishedAt,
            'updated_at' => $this->faker->dateTimeBetween($publishedAt, 'now'),
        ];
    }

    /**
     * Generate educational content
     */
    private function generateEducationalContent(): string
    {
        $sections = [
            "## Pendahuluan\n\n" . $this->faker->paragraph(3),
            "## Konsep Dasar\n\n" . $this->faker->paragraph(4) . "\n\n" . $this->faker->paragraph(3),
            "## Penjelasan Detail\n\n" . $this->faker->paragraph(5) . "\n\n### Poin Penting:\n\n" . 
            "- " . $this->faker->sentence() . "\n" .
            "- " . $this->faker->sentence() . "\n" .
            "- " . $this->faker->sentence() . "\n" .
            "- " . $this->faker->sentence(),
            "## Contoh Praktis\n\n" . $this->faker->paragraph(4) . "\n\n```\n" . $this->generateCodeExample() . "\n```",
            "## Tips dan Trik\n\n" . $this->faker->paragraph(3) . "\n\n> **Catatan Penting:** " . $this->faker->sentence(),
            "## Kesimpulan\n\n" . $this->faker->paragraph(2) . "\n\n" . $this->faker->paragraph(2),
        ];

        return implode("\n\n", $sections);
    }

    /**
     * Generate code example
     */
    private function generateCodeExample(): string
    {
        $examples = [
            "function calculateArea(radius) {\n    return Math.PI * radius * radius;\n}\n\nconsole.log(calculateArea(5));",
            "def fibonacci(n):\n    if n <= 1:\n        return n\n    return fibonacci(n-1) + fibonacci(n-2)\n\nprint(fibonacci(10))",
            "public class Calculator {\n    public static int add(int a, int b) {\n        return a + b;\n    }\n}",
            "SELECT students.name, AVG(grades.score) as average\nFROM students\nJOIN grades ON students.id = grades.student_id\nGROUP BY students.id;",
        ];

        return $this->faker->randomElement($examples);
    }

    /**
     * Generate relevant tags
     */
    private function generateTags(): array
    {
        $allTags = [
            'tutorial', 'pemula', 'menengah', 'lanjutan', 'praktis', 'teori',
            'matematika', 'fisika', 'kimia', 'biologi', 'programming', 'web',
            'mobile', 'database', 'algoritma', 'struktur data', 'machine learning',
            'artificial intelligence', 'data science', 'statistics', 'calculus',
            'algebra', 'geometry', 'trigonometry', 'probability', 'discrete math',
            'english', 'grammar', 'vocabulary', 'speaking', 'writing', 'reading',
            'listening', 'toefl', 'ielts', 'conversation', 'pronunciation',
            'scholarship', 'beasiswa', 'university', 'college', 'graduate',
            'undergraduate', 'research', 'thesis', 'academic', 'study abroad',
            'tips', 'tricks', 'strategy', 'method', 'technique', 'approach',
            'career', 'job', 'interview', 'resume', 'cv', 'professional',
        ];

        return $this->faker->randomElements($allTags, rand(3, 8));
    }

    /**
     * Indicate that the article is published
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'published',
            'published_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
        ]);
    }

    /**
     * Indicate that the article is draft
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'draft',
            'published_at' => null,
        ]);
    }

    /**
     * Indicate that the article is featured
     */
    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }

    /**
     * Indicate that the article is sticky
     */
    public function sticky(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_sticky' => true,
        ]);
    }

    /**
     * Indicate that the article is popular (high views)
     */
    public function popular(): static
    {
        return $this->state(fn (array $attributes) => [
            'views_count' => $this->faker->numberBetween(1000, 10000),
            'likes_count' => $this->faker->numberBetween(100, 1000),
            'shares_count' => $this->faker->numberBetween(50, 500),
        ]);
    }

    /**
     * Create article for specific category
     */
    public function forCategory(Category $category): static
    {
        return $this->state(fn (array $attributes) => [
            'category_id' => $category->id,
        ]);
    }

    /**
     * Create article by specific user
     */
    public function byUser(User $user): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => $user->id,
        ]);
    }
}

