<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

final class CsvProductSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $csvFile = base_path('20_БАДы_full_detail.csv');
        
        if (!file_exists($csvFile)) {
            $this->command->error('CSV file not found: ' . $csvFile);
            return;
        }

        $this->command->info('Reading CSV file...');
        
        // Read CSV with proper handling of multiline fields
        $file = fopen($csvFile, 'r');
        if ($file === false) {
            $this->command->error('Failed to open CSV file');
            return;
        }

        // Remove BOM if present
        $bom = fread($file, 3);
        if ($bom !== "\xEF\xBB\xBF") {
            rewind($file);
        }

        // Read header
        $header = fgetcsv($file, 0, ';');
        if ($header === false) {
            $this->command->error('Failed to read CSV header');
            fclose($file);
            return;
        }

        $this->command->info('CSV Header: ' . implode(' | ', $header));
        
        // Clear existing products
        $this->command->warn('Deleting all existing products...');
        DB::table('category_product')->delete();
        DB::table('favorites')->delete();
        DB::table('nutrient_product')->delete();
        DB::table('user_protocol_products')->delete();
        Product::query()->delete();
        $this->command->info('All products deleted.');

        // Create categories map
        $categories = [];
        $categoryMap = [
            'научное объяснение с доказательствами' => ['name' => 'С научным обоснованием', 'icon' => 'science', 'color' => '#3B82F6'],
            'важный микроэлемент' => ['name' => 'Микроэлементы', 'icon' => 'spa', 'color' => '#8B5CF6'],
            'ключевой внутриклеточный антиоксидант' => ['name' => 'Антиоксиданты', 'icon' => 'shield', 'color' => '#10B981'],
            'минерал' => ['name' => 'Минералы', 'icon' => 'layers', 'color' => '#F59E0B'],
            'жизненно важный жирорастворимый витамин' => ['name' => 'Жирорастворимые витамины', 'icon' => 'wb_sunny', 'color' => '#EF4444'],
            'жирорастворимый витамин' => ['name' => 'Жирорастворимые витамины', 'icon' => 'wb_sunny', 'color' => '#EF4444'],
            'водорастворимый витамин' => ['name' => 'Водорастворимые витамины', 'icon' => 'water_drop', 'color' => '#06B6D4'],
            'активная форма' => ['name' => 'Активные формы', 'icon' => 'bolt', 'color' => '#EC4899'],
            'ключевой незаменимый микроэлемент' => ['name' => 'Незаменимые микроэлементы', 'icon' => 'star', 'color' => '#F97316'],
            'гидролизованные коллагеновые пептиды' => ['name' => 'Белки и пептиды', 'icon' => 'fitness_center', 'color' => '#14B8A6'],
            'длинноцепочечные омега-3' => ['name' => 'Омега-3', 'icon' => 'favorite', 'color' => '#06B6D4'],
            'живые микроорганизмы' => ['name' => 'Пробиотики', 'icon' => 'biotech', 'color' => '#10B981'],
            'метаболиты эллагитанинов' => ['name' => 'Метаболиты', 'icon' => 'science', 'color' => '#8B5CF6'],
            'органическое соединение' => ['name' => 'Органические соединения', 'icon' => 'eco', 'color' => '#84CC16'],
            'пищевой энергетический субстрат' => ['name' => 'Энергетические субстраты', 'icon' => 'flash_on', 'color' => '#F59E0B'],
            'редкоземельный минерал' => ['name' => 'Минералы', 'icon' => 'layers', 'color' => '#F59E0B'],
            'природный адсорбент' => ['name' => 'Адсорбенты', 'icon' => 'filter_alt', 'color' => '#64748B'],
        ];

        $productsCount = 0;
        $errors = [];

        while (($row = fgetcsv($file, 0, ';')) !== false) {
            try {
                // Skip empty rows
                if (empty($row[0]) || empty($row[1])) {
                    continue;
                }

                $number = trim($row[0]);
                $name = trim($row[1]);
                $categoryType = trim($row[2] ?? '');
                $whyImportant = trim($row[3] ?? '');
                $keyFunctions = trim($row[4] ?? '');
                $sources = trim($row[5] ?? '');
                $foodSources = trim($row[6] ?? '');
                $safetyRisks = trim($row[7] ?? '');
                $synergies = trim($row[8] ?? '');
                $scientificConclusion = trim($row[9] ?? '');

                // Skip if name is empty
                if (empty($name)) {
                    continue;
                }

                // Create slug
                $slug = Str::slug($name);
                
                // Ensure unique slug
                $originalSlug = $slug;
                $counter = 1;
                while (Product::where('slug', $slug)->exists()) {
                    $slug = $originalSlug . '-' . $counter;
                    $counter++;
                }

                // Create short description from why_important or category_type
                $description = $whyImportant ?: $categoryType;
                if (strlen($description) > 500) {
                    $description = substr($description, 0, 497) . '...';
                }

                // Default price and image
                $price = rand(5000, 25000);
                $imageUrl = 'https://images.unsplash.com/photo-1607619056574-7b8d3ee536b2?w=800&h=800&fit=crop';
                
                // Create product
                $product = Product::create([
                    'name' => $name,
                    'slug' => $slug,
                    'form' => 'Капсулы',
                    'category_type' => $categoryType,
                    'description' => $description,
                    'why_important' => $whyImportant,
                    'key_functions' => $keyFunctions,
                    'sources' => $sources,
                    'food_sources' => $foodSources,
                    'safety_risks' => $safetyRisks,
                    'synergies' => $synergies,
                    'scientific_conclusion' => $scientificConclusion,
                    'price' => $price,
                    'image_url' => $imageUrl,
                    'research_count' => rand(5, 50),
                    'rating' => rand(40, 50) / 10,
                    'reviews_count' => rand(10, 300),
                ]);

                // Assign to category based on category_type
                $categoryAssigned = false;
                foreach ($categoryMap as $keyword => $catData) {
                    if (stripos($categoryType, $keyword) !== false) {
                        // Create category if not exists
                        if (!isset($categories[$catData['name']])) {
                            $categories[$catData['name']] = Category::firstOrCreate(
                                ['name' => $catData['name']],
                                [
                                    'slug' => Str::slug($catData['name']),
                                    'icon' => $catData['icon'],
                                    'color' => $catData['color'],
                                    'description' => 'Категория: ' . $catData['name'],
                                ]
                            );
                        }
                        
                        // Attach category to product
                        $product->categories()->attach($categories[$catData['name']]->id);
                        $categoryAssigned = true;
                        break;
                    }
                }

                // If no category matched, assign to default "Другое"
                if (!$categoryAssigned) {
                    if (!isset($categories['Другое'])) {
                        $categories['Другое'] = Category::firstOrCreate(
                            ['name' => 'Другое'],
                            [
                                'slug' => 'drugoe',
                                'icon' => 'category',
                                'color' => '#64748B',
                                'description' => 'Прочие добавки',
                            ]
                        );
                    }
                    $product->categories()->attach($categories['Другое']->id);
                }

                $productsCount++;
                $this->command->info("[$productsCount] Created: $name");

            } catch (\Exception $e) {
                $errors[] = "Row $productsCount: " . $e->getMessage();
                $this->command->error("Error processing row: " . $e->getMessage());
                continue;
            }
        }

        fclose($file);

        $this->command->info("✅ Successfully imported $productsCount products");
        $this->command->info("✅ Created " . count($categories) . " categories:");
        
        foreach ($categories as $name => $category) {
            $productsInCategory = $category->products()->count();
            $this->command->info("   - $name: $productsInCategory products");
        }

        if (!empty($errors)) {
            $this->command->warn("⚠ Errors encountered:");
            foreach ($errors as $error) {
                $this->command->warn("   - $error");
            }
        }
    }
}
