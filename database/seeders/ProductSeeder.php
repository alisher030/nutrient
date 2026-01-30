<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use App\Models\Nutrient;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

final class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Магний - 20 добавок
            ['name' => 'Magnesium Glycinate', 'form' => 'Капсулы', 'price' => 14000, 'nutrient' => 'magnesium', 'research' => 24, 'rating' => 4.8],
            ['name' => 'Magnesium Citrate', 'form' => 'Капсулы', 'price' => 11800, 'nutrient' => 'magnesium', 'research' => 21, 'rating' => 4.7],
            ['name' => 'Magnesium Malate', 'form' => 'Капсулы', 'price' => 13000, 'nutrient' => 'magnesium', 'research' => 18, 'rating' => 4.6],
            ['name' => 'Magnesium L-Threonate', 'form' => 'Капсулы', 'price' => 22000, 'nutrient' => 'magnesium', 'research' => 31, 'rating' => 4.9],
            ['name' => 'Magnesium Taurate', 'form' => 'Капсулы', 'price' => 12200, 'nutrient' => 'magnesium', 'research' => 19, 'rating' => 4.7],
            ['name' => 'Magnesium Oxide', 'form' => 'Таблетки', 'price' => 7400, 'nutrient' => 'magnesium', 'research' => 15, 'rating' => 4.2],
            ['name' => 'Magnesium Chloride', 'form' => 'Капсулы', 'price' => 9000, 'nutrient' => 'magnesium', 'research' => 16, 'rating' => 4.5],
            ['name' => 'Magnesium Aspartate', 'form' => 'Капсулы', 'price' => 13500, 'nutrient' => 'magnesium', 'research' => 17, 'rating' => 4.6],
            ['name' => 'Magnesium Orotate', 'form' => 'Капсулы', 'price' => 22500, 'nutrient' => 'magnesium', 'research' => 22, 'rating' => 4.8],
            ['name' => 'Chelated Magnesium', 'form' => 'Таблетки', 'price' => 19800, 'nutrient' => 'magnesium', 'research' => 20, 'rating' => 4.7],
            ['name' => 'Magnesium + B6', 'form' => 'Капсулы', 'price' => 4400, 'nutrient' => 'magnesium', 'research' => 25, 'rating' => 4.8],
            ['name' => 'Magnesium + Zinc', 'form' => 'Капсулы', 'price' => 3600, 'nutrient' => 'magnesium', 'research' => 23, 'rating' => 4.7],
            ['name' => 'Magnesium + Potassium', 'form' => 'Капсулы', 'price' => 6500, 'nutrient' => 'magnesium', 'research' => 18, 'rating' => 4.6],
            ['name' => 'Magnesium + Taurine', 'form' => 'Капсулы', 'price' => 15500, 'nutrient' => 'magnesium', 'research' => 21, 'rating' => 4.7],
            ['name' => 'Magnesium Complex', 'form' => 'Капсулы', 'price' => 12300, 'nutrient' => 'magnesium', 'research' => 27, 'rating' => 4.8],
            ['name' => 'Liquid Magnesium', 'form' => 'Жидкость', 'price' => 870, 'nutrient' => 'magnesium', 'research' => 14, 'rating' => 4.5],
            ['name' => 'Magnesium Powder', 'form' => 'Порошок', 'price' => 9900, 'nutrient' => 'magnesium', 'research' => 16, 'rating' => 4.6],
            ['name' => 'Magnesium Sleep Formula', 'form' => 'Капсулы', 'price' => 18500, 'nutrient' => 'magnesium', 'research' => 29, 'rating' => 4.9],
            ['name' => 'Magnesium Stress Formula', 'form' => 'Капсулы', 'price' => 20000, 'nutrient' => 'magnesium', 'research' => 26, 'rating' => 4.8],
            ['name' => 'Magnesium Recovery', 'form' => 'Порошок', 'price' => 16000, 'nutrient' => 'magnesium', 'research' => 19, 'rating' => 4.7],

            // Витамины группы B - 20 БАДов
            ['name' => 'B-Complex Standard', 'form' => 'Капсулы', 'price' => 8000, 'nutrient' => 'vitamin-b-complex', 'research' => 56, 'rating' => 4.7],
            ['name' => 'High Potency B-Complex', 'form' => 'Капсулы', 'price' => 12000, 'nutrient' => 'vitamin-b-complex', 'research' => 52, 'rating' => 4.8],
            ['name' => 'B-50 Complex', 'form' => 'Таблетки', 'price' => 10000, 'nutrient' => 'vitamin-b-complex', 'research' => 48, 'rating' => 4.7],
            ['name' => 'B-100 Complex', 'form' => 'Таблетки', 'price' => 13000, 'nutrient' => 'vitamin-b-complex', 'research' => 50, 'rating' => 4.8],
            ['name' => 'Activated B-Complex', 'form' => 'Капсулы', 'price' => 20000, 'nutrient' => 'vitamin-b-complex', 'research' => 58, 'rating' => 4.9],
            ['name' => 'B-Complex + Vitamin C', 'form' => 'Капсулы', 'price' => 9000, 'nutrient' => 'vitamin-b-complex', 'research' => 54, 'rating' => 4.7],
            ['name' => 'B-Complex + Magnesium', 'form' => 'Капсулы', 'price' => 11500, 'nutrient' => 'vitamin-b-complex', 'research' => 55, 'rating' => 4.8],
            ['name' => 'B-Complex + Zinc', 'form' => 'Капсулы', 'price' => 10500, 'nutrient' => 'vitamin-b-complex', 'research' => 51, 'rating' => 4.7],
            ['name' => 'B-Complex for Energy', 'form' => 'Капсулы', 'price' => 9500, 'nutrient' => 'vitamin-b-complex', 'research' => 53, 'rating' => 4.8],
            ['name' => 'B-Complex for Stress', 'form' => 'Капсулы', 'price' => 14000, 'nutrient' => 'vitamin-b-complex', 'research' => 57, 'rating' => 4.8],
            ['name' => 'B-Complex for Brain', 'form' => 'Капсулы', 'price' => 16000, 'nutrient' => 'vitamin-b-complex', 'research' => 59, 'rating' => 4.9],
            ['name' => 'B-Complex for Skin & Hair', 'form' => 'Капсулы', 'price' => 10000, 'nutrient' => 'vitamin-b-complex', 'research' => 49, 'rating' => 4.6],
            ['name' => 'B12 Methylcobalamin', 'form' => 'Капсулы', 'price' => 9000, 'nutrient' => 'vitamin-b-complex', 'research' => 62, 'rating' => 4.9],
            ['name' => 'B6 P-5-P', 'form' => 'Капсулы', 'price' => 7000, 'nutrient' => 'vitamin-b-complex', 'research' => 47, 'rating' => 4.6],
            ['name' => 'B1 Thiamine', 'form' => 'Таблетки', 'price' => 6000, 'nutrient' => 'vitamin-b-complex', 'research' => 38, 'rating' => 4.5],
            ['name' => 'B2 Riboflavin', 'form' => 'Таблетки', 'price' => 6000, 'nutrient' => 'vitamin-b-complex', 'research' => 36, 'rating' => 4.5],
            ['name' => 'B3 Niacin', 'form' => 'Капсулы', 'price' => 6500, 'nutrient' => 'vitamin-b-complex', 'research' => 44, 'rating' => 4.6],
            ['name' => 'B5 Pantothenic Acid', 'form' => 'Капсулы', 'price' => 7500, 'nutrient' => 'vitamin-b-complex', 'research' => 40, 'rating' => 4.6],
            ['name' => 'B7 Biotin', 'form' => 'Капсулы', 'price' => 8000, 'nutrient' => 'vitamin-b-complex', 'research' => 45, 'rating' => 4.7],
            ['name' => 'Liquid B-Complex', 'form' => 'Жидкость', 'price' => 11000, 'nutrient' => 'vitamin-b-complex', 'research' => 50, 'rating' => 4.7],

            // L-теанин - 20 БАДов
            ['name' => 'L-Theanine 100mg', 'form' => 'Капсулы', 'price' => 8000, 'nutrient' => 'l-theanine', 'research' => 34, 'rating' => 4.7],
            ['name' => 'L-Theanine 200mg', 'form' => 'Капсулы', 'price' => 12500, 'nutrient' => 'l-theanine', 'research' => 34, 'rating' => 4.8],
            ['name' => 'L-Theanine + Caffeine', 'form' => 'Капсулы', 'price' => 15000, 'nutrient' => 'l-theanine', 'research' => 42, 'rating' => 4.9],
            ['name' => 'L-Theanine + GABA', 'form' => 'Капсулы', 'price' => 15000, 'nutrient' => 'l-theanine', 'research' => 38, 'rating' => 4.8],
            ['name' => 'L-Theanine + Ashwagandha', 'form' => 'Капсулы', 'price' => 19000, 'nutrient' => 'l-theanine', 'research' => 45, 'rating' => 4.9],
            ['name' => 'L-Theanine + Magnesium', 'form' => 'Капсулы', 'price' => 15000, 'nutrient' => 'l-theanine', 'research' => 40, 'rating' => 4.8],
            ['name' => 'L-Theanine + B-Complex', 'form' => 'Капсулы', 'price' => 16500, 'nutrient' => 'l-theanine', 'research' => 43, 'rating' => 4.8],
            ['name' => 'L-Theanine + Rhodiola', 'form' => 'Капсулы', 'price' => 19500, 'nutrient' => 'l-theanine', 'research' => 41, 'rating' => 4.9],
            ['name' => 'L-Theanine + 5-HTP', 'form' => 'Капсулы', 'price' => 18000, 'nutrient' => 'l-theanine', 'research' => 36, 'rating' => 4.7],
            ['name' => 'L-Theanine + Melatonin', 'form' => 'Капсулы', 'price' => 18000, 'nutrient' => 'l-theanine', 'research' => 39, 'rating' => 4.8],
            ['name' => 'L-Theanine + Zinc', 'form' => 'Капсулы', 'price' => 13500, 'nutrient' => 'l-theanine', 'research' => 35, 'rating' => 4.7],
            ['name' => 'L-Theanine + Vitamin D', 'form' => 'Капсулы', 'price' => 14000, 'nutrient' => 'l-theanine', 'research' => 37, 'rating' => 4.7],
            ['name' => 'L-Theanine Triple Complex', 'form' => 'Капсулы', 'price' => 25000, 'nutrient' => 'l-theanine', 'research' => 48, 'rating' => 4.9],
            ['name' => 'L-Theanine + Phosphatidylserine', 'form' => 'Капсулы', 'price' => 23000, 'nutrient' => 'l-theanine', 'research' => 44, 'rating' => 4.8],
            ['name' => 'L-Theanine + Lions Mane', 'form' => 'Капсулы', 'price' => 26000, 'nutrient' => 'l-theanine', 'research' => 46, 'rating' => 4.9],
            ['name' => 'L-Theanine Liquid Drops', 'form' => 'Жидкость', 'price' => 11000, 'nutrient' => 'l-theanine', 'research' => 32, 'rating' => 4.6],
            ['name' => 'L-Theanine Chewables', 'form' => 'Жевательные', 'price' => 11500, 'nutrient' => 'l-theanine', 'research' => 33, 'rating' => 4.6],
            ['name' => 'L-Theanine Gummies', 'form' => 'Жевательные', 'price' => 13000, 'nutrient' => 'l-theanine', 'research' => 34, 'rating' => 4.7],
            ['name' => 'L-Theanine High Dose 400mg', 'form' => 'Капсулы', 'price' => 22000, 'nutrient' => 'l-theanine', 'research' => 38, 'rating' => 4.8],
            ['name' => 'L-Theanine Nerve Complex', 'form' => 'Капсулы', 'price' => 19500, 'nutrient' => 'l-theanine', 'research' => 42, 'rating' => 4.8],

            // Ашваганда - 20 БАДов
            ['name' => 'Ashwagandha Root Extract', 'form' => 'Капсулы', 'price' => 9500, 'nutrient' => 'ashwagandha', 'research' => 41, 'rating' => 4.7],
            ['name' => 'KSM-66 Ashwagandha', 'form' => 'Капсулы', 'price' => 20000, 'nutrient' => 'ashwagandha', 'research' => 52, 'rating' => 4.9],
            ['name' => 'Sensoril Ashwagandha', 'form' => 'Капсулы', 'price' => 22500, 'nutrient' => 'ashwagandha', 'research' => 48, 'rating' => 4.9],
            ['name' => 'Ashwagandha + Rhodiola', 'form' => 'Капсулы', 'price' => 24000, 'nutrient' => 'ashwagandha', 'research' => 55, 'rating' => 4.9],
            ['name' => 'Ashwagandha + L-Theanine', 'form' => 'Капсулы', 'price' => 19500, 'nutrient' => 'ashwagandha', 'research' => 50, 'rating' => 4.8],
            ['name' => 'Ashwagandha + Magnesium', 'form' => 'Капсулы', 'price' => 18000, 'nutrient' => 'ashwagandha', 'research' => 47, 'rating' => 4.8],
            ['name' => 'Ashwagandha + B-Complex', 'form' => 'Капсулы', 'price' => 21000, 'nutrient' => 'ashwagandha', 'research' => 51, 'rating' => 4.8],
            ['name' => 'Ashwagandha + Vitamin D', 'form' => 'Капсулы', 'price' => 16000, 'nutrient' => 'ashwagandha', 'research' => 46, 'rating' => 4.7],
            ['name' => 'Ashwagandha + Zinc', 'form' => 'Капсулы', 'price' => 15000, 'nutrient' => 'ashwagandha', 'research' => 44, 'rating' => 4.7],
            ['name' => 'Ashwagandha + Holy Basil', 'form' => 'Капсулы', 'price' => 17000, 'nutrient' => 'ashwagandha', 'research' => 43, 'rating' => 4.7],
            ['name' => 'Ashwagandha + Ginseng', 'form' => 'Капсулы', 'price' => 23000, 'nutrient' => 'ashwagandha', 'research' => 49, 'rating' => 4.8],
            ['name' => 'Ashwagandha Gummies', 'form' => 'Жевательные', 'price' => 13000, 'nutrient' => 'ashwagandha', 'research' => 39, 'rating' => 4.6],
            ['name' => 'Ashwagandha Liquid Extract', 'form' => 'Жидкость', 'price' => 11000, 'nutrient' => 'ashwagandha', 'research' => 38, 'rating' => 4.6],
            ['name' => 'Ashwagandha + Black Pepper', 'form' => 'Капсулы', 'price' => 19500, 'nutrient' => 'ashwagandha', 'research' => 45, 'rating' => 4.8],
            ['name' => 'Ashwagandha Triple Blend', 'form' => 'Капсулы', 'price' => 28500, 'nutrient' => 'ashwagandha', 'research' => 58, 'rating' => 4.9],
            ['name' => 'Ashwagandha + Vitamin B6', 'form' => 'Капсулы', 'price' => 15500, 'nutrient' => 'ashwagandha', 'research' => 43, 'rating' => 4.7],
            ['name' => 'Ashwagandha + Omega-3', 'form' => 'Капсулы', 'price' => 26000, 'nutrient' => 'ashwagandha', 'research' => 54, 'rating' => 4.9],
            ['name' => 'Ashwagandha for Sleep', 'form' => 'Капсулы', 'price' => 18000, 'nutrient' => 'ashwagandha', 'research' => 46, 'rating' => 4.8],
            ['name' => 'Ashwagandha + Turmeric', 'form' => 'Капсулы', 'price' => 21000, 'nutrient' => 'ashwagandha', 'research' => 48, 'rating' => 4.8],
            ['name' => 'Ashwagandha + Probiotics', 'form' => 'Капсулы', 'price' => 24000, 'nutrient' => 'ashwagandha', 'research' => 50, 'rating' => 4.8],

            // Родиола - 20 БАДов
            ['name' => 'Rhodiola Rosea Extract', 'form' => 'Капсулы', 'price' => 11000, 'nutrient' => 'rhodiola-rosea', 'research' => 29, 'rating' => 4.7],
            ['name' => 'Rhodiola Rosea 500mg', 'form' => 'Капсулы', 'price' => 13000, 'nutrient' => 'rhodiola-rosea', 'research' => 29, 'rating' => 4.7],
            ['name' => 'Rhodiola + Ashwagandha', 'form' => 'Капсулы', 'price' => 24000, 'nutrient' => 'rhodiola-rosea', 'research' => 48, 'rating' => 4.9],
            ['name' => 'Rhodiola + L-Theanine', 'form' => 'Капсулы', 'price' => 20000, 'nutrient' => 'rhodiola-rosea', 'research' => 42, 'rating' => 4.8],
            ['name' => 'Rhodiola + B-Complex', 'form' => 'Капсулы', 'price' => 18000, 'nutrient' => 'rhodiola-rosea', 'research' => 44, 'rating' => 4.8],
            ['name' => 'Rhodiola + Caffeine', 'form' => 'Капсулы', 'price' => 21000, 'nutrient' => 'rhodiola-rosea', 'research' => 38, 'rating' => 4.7],
            ['name' => 'Rhodiola + Ginseng', 'form' => 'Капсулы', 'price' => 23000, 'nutrient' => 'rhodiola-rosea', 'research' => 40, 'rating' => 4.8],
            ['name' => 'Rhodiola + CoQ10', 'form' => 'Капсулы', 'price' => 26000, 'nutrient' => 'rhodiola-rosea', 'research' => 46, 'rating' => 4.9],
            ['name' => 'Rhodiola + Magnesium', 'form' => 'Капсулы', 'price' => 19500, 'nutrient' => 'rhodiola-rosea', 'research' => 41, 'rating' => 4.8],
            ['name' => 'Rhodiola + Vitamin D', 'form' => 'Капсулы', 'price' => 16000, 'nutrient' => 'rhodiola-rosea', 'research' => 37, 'rating' => 4.7],
            ['name' => 'Rhodiola + Zinc', 'form' => 'Капсулы', 'price' => 14500, 'nutrient' => 'rhodiola-rosea', 'research' => 35, 'rating' => 4.7],
            ['name' => 'Rhodiola + Vitamin C', 'form' => 'Капсулы', 'price' => 17000, 'nutrient' => 'rhodiola-rosea', 'research' => 39, 'rating' => 4.7],
            ['name' => 'Rhodiola + Omega-3', 'form' => 'Капсулы', 'price' => 26000, 'nutrient' => 'rhodiola-rosea', 'research' => 45, 'rating' => 4.8],
            ['name' => 'Rhodiola + Probiotics', 'form' => 'Капсулы', 'price' => 24000, 'nutrient' => 'rhodiola-rosea', 'research' => 42, 'rating' => 4.8],
            ['name' => 'Rhodiola Gummies', 'form' => 'Жевательные', 'price' => 13000, 'nutrient' => 'rhodiola-rosea', 'research' => 27, 'rating' => 4.6],
            ['name' => 'Rhodiola Liquid Extract', 'form' => 'Жидкость', 'price' => 11000, 'nutrient' => 'rhodiola-rosea', 'research' => 26, 'rating' => 4.6],
            ['name' => 'Rhodiola High Strength', 'form' => 'Капсулы', 'price' => 20500, 'nutrient' => 'rhodiola-rosea', 'research' => 32, 'rating' => 4.8],
            ['name' => 'Rhodiola Adaptogenic Blend', 'form' => 'Капсулы', 'price' => 28000, 'nutrient' => 'rhodiola-rosea', 'research' => 52, 'rating' => 4.9],
            ['name' => 'Rhodiola for Focus', 'form' => 'Капсулы', 'price' => 21000, 'nutrient' => 'rhodiola-rosea', 'research' => 36, 'rating' => 4.8],
            ['name' => 'Rhodiola Energy Complex', 'form' => 'Капсулы', 'price' => 23000, 'nutrient' => 'rhodiola-rosea', 'research' => 41, 'rating' => 4.8],

            // Омега-3 - 20 БАДов
            ['name' => 'Fish Oil 1000mg', 'form' => 'Капсулы', 'price' => 9500, 'nutrient' => 'omega-3', 'research' => 68, 'rating' => 4.7],
            ['name' => 'Omega-3 1200mg', 'form' => 'Капсулы', 'price' => 13000, 'nutrient' => 'omega-3', 'research' => 68, 'rating' => 4.8],
            ['name' => 'Omega-3 2000mg', 'form' => 'Капсулы', 'price' => 16500, 'nutrient' => 'omega-3', 'research' => 68, 'rating' => 4.8],
            ['name' => 'Triple Strength Omega-3', 'form' => 'Капсулы', 'price' => 24000, 'nutrient' => 'omega-3', 'research' => 72, 'rating' => 4.9],
            ['name' => 'Omega-3 + Vitamin D3', 'form' => 'Капсулы', 'price' => 16000, 'nutrient' => 'omega-3', 'research' => 75, 'rating' => 4.9],
            ['name' => 'Omega-3 + CoQ10', 'form' => 'Капсулы', 'price' => 26000, 'nutrient' => 'omega-3', 'research' => 78, 'rating' => 4.9],
            ['name' => 'Omega-3 + Turmeric', 'form' => 'Капсулы', 'price' => 23000, 'nutrient' => 'omega-3', 'research' => 71, 'rating' => 4.8],
            ['name' => 'Omega-3 EPA High Strength', 'form' => 'Капсулы', 'price' => 25000, 'nutrient' => 'omega-3', 'research' => 80, 'rating' => 4.9],
            ['name' => 'Omega-3 DHA Focus Formula', 'form' => 'Капсулы', 'price' => 23000, 'nutrient' => 'omega-3', 'research' => 76, 'rating' => 4.9],
            ['name' => 'Omega-3 Gummies', 'form' => 'Жевательные', 'price' => 12500, 'nutrient' => 'omega-3', 'research' => 64, 'rating' => 4.6],
            ['name' => 'Omega-3 Liquid', 'form' => 'Жидкость', 'price' => 11000, 'nutrient' => 'omega-3', 'research' => 62, 'rating' => 4.6],
            ['name' => 'Algal Oil Vegan Omega-3', 'form' => 'Капсулы', 'price' => 20000, 'nutrient' => 'omega-3', 'research' => 58, 'rating' => 4.7],
            ['name' => 'Omega-3 + Astaxanthin', 'form' => 'Капсулы', 'price' => 28500, 'nutrient' => 'omega-3', 'research' => 74, 'rating' => 4.9],
            ['name' => 'Omega-3 + Ginger', 'form' => 'Капсулы', 'price' => 23000, 'nutrient' => 'omega-3', 'research' => 70, 'rating' => 4.8],
            ['name' => 'Omega-3 + Vitamin E', 'form' => 'Капсулы', 'price' => 20500, 'nutrient' => 'omega-3', 'research' => 73, 'rating' => 4.8],
            ['name' => 'Omega-3 For Joints', 'form' => 'Капсулы', 'price' => 22000, 'nutrient' => 'omega-3', 'research' => 69, 'rating' => 4.8],
            ['name' => 'Omega-3 Brain & Memory', 'form' => 'Капсулы', 'price' => 24000, 'nutrient' => 'omega-3', 'research' => 77, 'rating' => 4.9],
            ['name' => 'Omega-3 High Absorption', 'form' => 'Капсулы', 'price' => 26000, 'nutrient' => 'omega-3', 'research' => 71, 'rating' => 4.8],
            ['name' => 'Omega-3 + Probiotics', 'form' => 'Капсулы', 'price' => 25000, 'nutrient' => 'omega-3', 'research' => 74, 'rating' => 4.8],
            ['name' => 'Omega-3 + Vitamin K2', 'form' => 'Капсулы', 'price' => 28000, 'nutrient' => 'omega-3', 'research' => 76, 'rating' => 4.9],

            // Коэнзим Q10 - 20 БАДов
            ['name' => 'CoQ10 100mg', 'form' => 'Капсулы', 'price' => 12500, 'nutrient' => 'coenzyme-q10', 'research' => 43, 'rating' => 4.7],
            ['name' => 'CoQ10 200mg', 'form' => 'Капсулы', 'price' => 18500, 'nutrient' => 'coenzyme-q10', 'research' => 43, 'rating' => 4.8],
            ['name' => 'Ubiquinone CoQ10', 'form' => 'Капсулы', 'price' => 14000, 'nutrient' => 'coenzyme-q10', 'research' => 40, 'rating' => 4.7],
            ['name' => 'Ubiquinol Active Form', 'form' => 'Капсулы', 'price' => 24000, 'nutrient' => 'coenzyme-q10', 'research' => 48, 'rating' => 4.9],
            ['name' => 'CoQ10 + Omega-3', 'form' => 'Капсулы', 'price' => 26000, 'nutrient' => 'coenzyme-q10', 'research' => 55, 'rating' => 4.9],
            ['name' => 'CoQ10 + Vitamin E', 'form' => 'Капсулы', 'price' => 20500, 'nutrient' => 'coenzyme-q10', 'research' => 51, 'rating' => 4.8],
            ['name' => 'CoQ10 + Magnesium', 'form' => 'Капсулы', 'price' => 19000, 'nutrient' => 'coenzyme-q10', 'research' => 47, 'rating' => 4.8],
            ['name' => 'CoQ10 + Selenium', 'form' => 'Капсулы', 'price' => 22000, 'nutrient' => 'coenzyme-q10', 'research' => 49, 'rating' => 4.8],
            ['name' => 'CoQ10 + Alpha-Lipoic Acid', 'form' => 'Капсулы', 'price' => 24000, 'nutrient' => 'coenzyme-q10', 'research' => 52, 'rating' => 4.9],
            ['name' => 'CoQ10 + L-Carnitine', 'form' => 'Капсулы', 'price' => 24000, 'nutrient' => 'coenzyme-q10', 'research' => 50, 'rating' => 4.8],
            ['name' => 'CoQ10 + Turmeric', 'form' => 'Капсулы', 'price' => 24000, 'nutrient' => 'coenzyme-q10', 'research' => 48, 'rating' => 4.8],
            ['name' => 'CoQ10 + Vitamin D3', 'form' => 'Капсулы', 'price' => 22500, 'nutrient' => 'coenzyme-q10', 'research' => 51, 'rating' => 4.8],
            ['name' => 'CoQ10 + B-Complex', 'form' => 'Капсулы', 'price' => 20000, 'nutrient' => 'coenzyme-q10', 'research' => 49, 'rating' => 4.8],
            ['name' => 'CoQ10 + Resveratrol', 'form' => 'Капсулы', 'price' => 26000, 'nutrient' => 'coenzyme-q10', 'research' => 53, 'rating' => 4.9],
            ['name' => 'CoQ10 + Zinc', 'form' => 'Капсулы', 'price' => 19000, 'nutrient' => 'coenzyme-q10', 'research' => 46, 'rating' => 4.7],
            ['name' => 'CoQ10 High Absorption', 'form' => 'Капсулы', 'price' => 26000, 'nutrient' => 'coenzyme-q10', 'research' => 54, 'rating' => 4.9],
            ['name' => 'CoQ10 + Garlic Extract', 'form' => 'Капсулы', 'price' => 21500, 'nutrient' => 'coenzyme-q10', 'research' => 47, 'rating' => 4.8],
            ['name' => 'CoQ10 Liquid Softgels', 'form' => 'Капсулы', 'price' => 16000, 'nutrient' => 'coenzyme-q10', 'research' => 44, 'rating' => 4.7],
            ['name' => 'Nano-CoQ10', 'form' => 'Капсулы', 'price' => 29000, 'nutrient' => 'coenzyme-q10', 'research' => 56, 'rating' => 4.9],
            ['name' => 'CoQ10 + Green Tea', 'form' => 'Капсулы', 'price' => 24000, 'nutrient' => 'coenzyme-q10', 'research' => 50, 'rating' => 4.8],

            // Берберин - 20 БАДов
            ['name' => 'Berberine 500mg', 'form' => 'Капсулы', 'price' => 15500, 'nutrient' => 'berberine', 'research' => 42, 'rating' => 4.8],
            ['name' => 'Berberine + Cinnamon', 'form' => 'Капсулы', 'price' => 18000, 'nutrient' => 'berberine', 'research' => 45, 'rating' => 4.8],
            ['name' => 'Berberine + Chromium', 'form' => 'Капсулы', 'price' => 19000, 'nutrient' => 'berberine', 'research' => 48, 'rating' => 4.8],
            ['name' => 'Berberine + Alpha-Lipoic Acid', 'form' => 'Капсулы', 'price' => 21000, 'nutrient' => 'berberine', 'research' => 50, 'rating' => 4.9],
            ['name' => 'Berberine HCL Extract', 'form' => 'Капсулы', 'price' => 22500, 'nutrient' => 'berberine', 'research' => 46, 'rating' => 4.8],
            ['name' => 'Berberine + Probiotics', 'form' => 'Капсулы', 'price' => 24000, 'nutrient' => 'berberine', 'research' => 52, 'rating' => 4.9],
            ['name' => 'Berberine + Gymnema', 'form' => 'Капсулы', 'price' => 21500, 'nutrient' => 'berberine', 'research' => 47, 'rating' => 4.8],
            ['name' => 'Berberine + Green Tea', 'form' => 'Капсулы', 'price' => 22500, 'nutrient' => 'berberine', 'research' => 49, 'rating' => 4.8],
            ['name' => 'Berberine + Omega-3', 'form' => 'Капсулы', 'price' => 26000, 'nutrient' => 'berberine', 'research' => 56, 'rating' => 4.9],
            ['name' => 'Berberine + Garlic', 'form' => 'Капсулы', 'price' => 23500, 'nutrient' => 'berberine', 'research' => 48, 'rating' => 4.8],
            ['name' => 'Berberine + Resveratrol', 'form' => 'Капсулы', 'price' => 26500, 'nutrient' => 'berberine', 'research' => 54, 'rating' => 4.9],
            ['name' => 'Berberine + B-Complex', 'form' => 'Капсулы', 'price' => 21000, 'nutrient' => 'berberine', 'research' => 51, 'rating' => 4.8],
            ['name' => 'Berberine + Chromium Picolinate', 'form' => 'Капсулы', 'price' => 19500, 'nutrient' => 'berberine', 'research' => 53, 'rating' => 4.9],
            ['name' => 'Berberine Triple Complex', 'form' => 'Капсулы', 'price' => 24000, 'nutrient' => 'berberine', 'research' => 58, 'rating' => 4.9],
            ['name' => 'Berberine + Bitter Melon', 'form' => 'Капсулы', 'price' => 21500, 'nutrient' => 'berberine', 'research' => 46, 'rating' => 4.7],
            ['name' => 'Berberine + Turmeric', 'form' => 'Капсулы', 'price' => 22500, 'nutrient' => 'berberine', 'research' => 50, 'rating' => 4.8],
            ['name' => 'Berberine + CLA', 'form' => 'Капсулы', 'price' => 24000, 'nutrient' => 'berberine', 'research' => 49, 'rating' => 4.8],
            ['name' => 'Berberine + CoQ10', 'form' => 'Капсулы', 'price' => 25500, 'nutrient' => 'berberine', 'research' => 55, 'rating' => 4.9],
            ['name' => 'Berberine Powder', 'form' => 'Порошок', 'price' => 16000, 'nutrient' => 'berberine', 'research' => 40, 'rating' => 4.6],
            ['name' => 'Berberine High Potency', 'form' => 'Капсулы', 'price' => 24000, 'nutrient' => 'berberine', 'research' => 52, 'rating' => 4.9],

            // Калий - 20 БАДов
            ['name' => 'Potassium Citrate 99mg', 'form' => 'Таблетки', 'price' => 6500, 'nutrient' => 'potassium', 'research' => 39, 'rating' => 4.6],
            ['name' => 'Potassium Gluconate 99mg', 'form' => 'Таблетки', 'price' => 6500, 'nutrient' => 'potassium', 'research' => 39, 'rating' => 4.6],
            ['name' => 'Potassium Chloride', 'form' => 'Таблетки', 'price' => 7000, 'nutrient' => 'potassium', 'research' => 37, 'rating' => 4.5],
            ['name' => 'Potassium + Magnesium', 'form' => 'Капсулы', 'price' => 10000, 'nutrient' => 'potassium', 'research' => 46, 'rating' => 4.8],
            ['name' => 'Potassium Electrolyte Complex', 'form' => 'Капсулы', 'price' => 10500, 'nutrient' => 'potassium', 'research' => 43, 'rating' => 4.7],
            ['name' => 'Potassium + Taurine', 'form' => 'Капсулы', 'price' => 11500, 'nutrient' => 'potassium', 'research' => 41, 'rating' => 4.7],
            ['name' => 'Potassium + B-Complex', 'form' => 'Капсулы', 'price' => 11500, 'nutrient' => 'potassium', 'research' => 44, 'rating' => 4.7],
            ['name' => 'Potassium + Vitamin D', 'form' => 'Капсулы', 'price' => 10000, 'nutrient' => 'potassium', 'research' => 42, 'rating' => 4.7],
            ['name' => 'Potassium + Calcium', 'form' => 'Капсулы', 'price' => 10000, 'nutrient' => 'potassium', 'research' => 45, 'rating' => 4.7],
            ['name' => 'Potassium Powder', 'form' => 'Порошок', 'price' => 9000, 'nutrient' => 'potassium', 'research' => 36, 'rating' => 4.6],
            ['name' => 'Potassium Liquid Drops', 'form' => 'Жидкость', 'price' => 8000, 'nutrient' => 'potassium', 'research' => 35, 'rating' => 4.5],
            ['name' => 'Potassium Gummies', 'form' => 'Жевательные', 'price' => 9000, 'nutrient' => 'potassium', 'research' => 37, 'rating' => 4.6],
            ['name' => 'Potassium Electrolyte Mix', 'form' => 'Порошок', 'price' => 11000, 'nutrient' => 'potassium', 'research' => 40, 'rating' => 4.7],
            ['name' => 'Potassium + Creatine', 'form' => 'Порошок', 'price' => 13000, 'nutrient' => 'potassium', 'research' => 38, 'rating' => 4.6],
            ['name' => 'Potassium + L-Carnitine', 'form' => 'Капсулы', 'price' => 11500, 'nutrient' => 'potassium', 'research' => 39, 'rating' => 4.7],
            ['name' => 'Potassium + CoQ10', 'form' => 'Капсулы', 'price' => 15000, 'nutrient' => 'potassium', 'research' => 48, 'rating' => 4.8],
            ['name' => 'Potassium + Chromium', 'form' => 'Капсулы', 'price' => 13000, 'nutrient' => 'potassium', 'research' => 41, 'rating' => 4.7],
            ['name' => 'Potassium High Potency', 'form' => 'Таблетки', 'price' => 13500, 'nutrient' => 'potassium', 'research' => 40, 'rating' => 4.7],
            ['name' => 'Potassium + Zinc', 'form' => 'Капсулы', 'price' => 12000, 'nutrient' => 'potassium', 'research' => 43, 'rating' => 4.7],
            ['name' => 'Potassium + Probiotics', 'form' => 'Капсулы', 'price' => 16000, 'nutrient' => 'potassium', 'research' => 45, 'rating' => 4.8],

            // Хром пиколинат - 20 БАДов
            ['name' => 'Chromium Picolinate 200mcg', 'form' => 'Капсулы', 'price' => 6500, 'nutrient' => 'chromium-picolinate', 'research' => 22, 'rating' => 4.6],
            ['name' => 'Chromium Picolinate 500mcg', 'form' => 'Капсулы', 'price' => 10000, 'nutrient' => 'chromium-picolinate', 'research' => 22, 'rating' => 4.7],
            ['name' => 'Chromium + Berberine', 'form' => 'Капсулы', 'price' => 19000, 'nutrient' => 'chromium-picolinate', 'research' => 38, 'rating' => 4.9],
            ['name' => 'Chromium + Cinnamon', 'form' => 'Капсулы', 'price' => 13000, 'nutrient' => 'chromium-picolinate', 'research' => 28, 'rating' => 4.7],
            ['name' => 'Chromium + Gymnema', 'form' => 'Капсулы', 'price' => 18500, 'nutrient' => 'chromium-picolinate', 'research' => 30, 'rating' => 4.8],
            ['name' => 'Chromium + Vanadium', 'form' => 'Капсулы', 'price' => 15500, 'nutrient' => 'chromium-picolinate', 'research' => 26, 'rating' => 4.7],
            ['name' => 'Chromium + Zinc', 'form' => 'Капсулы', 'price' => 11500, 'nutrient' => 'chromium-picolinate', 'research' => 32, 'rating' => 4.7],
            ['name' => 'Chromium + B-Complex', 'form' => 'Капсулы', 'price' => 12000, 'nutrient' => 'chromium-picolinate', 'research' => 35, 'rating' => 4.7],
            ['name' => 'Chromium + Alpha-Lipoic', 'form' => 'Капсулы', 'price' => 19500, 'nutrient' => 'chromium-picolinate', 'research' => 36, 'rating' => 4.8],
            ['name' => 'Chromium + Green Tea', 'form' => 'Капсулы', 'price' => 18500, 'nutrient' => 'chromium-picolinate', 'research' => 33, 'rating' => 4.8],
            ['name' => 'Chromium + Omega-3', 'form' => 'Капсулы', 'price' => 23000, 'nutrient' => 'chromium-picolinate', 'research' => 40, 'rating' => 4.8],
            ['name' => 'Chromium + Probiotics', 'form' => 'Капсулы', 'price' => 23000, 'nutrient' => 'chromium-picolinate', 'research' => 38, 'rating' => 4.8],
            ['name' => 'Chromium Triple Complex', 'form' => 'Капсулы', 'price' => 21500, 'nutrient' => 'chromium-picolinate', 'research' => 42, 'rating' => 4.9],
            ['name' => 'Chromium High Absorption', 'form' => 'Капсулы', 'price' => 16000, 'nutrient' => 'chromium-picolinate', 'research' => 29, 'rating' => 4.7],
            ['name' => 'Chromium + Bitter Melon', 'form' => 'Капсулы', 'price' => 14000, 'nutrient' => 'chromium-picolinate', 'research' => 27, 'rating' => 4.6],
            ['name' => 'Chromium + L-Carnitine', 'form' => 'Капсулы', 'price' => 16000, 'nutrient' => 'chromium-picolinate', 'research' => 31, 'rating' => 4.7],
            ['name' => 'Chromium + Biotin', 'form' => 'Капсулы', 'price' => 19500, 'nutrient' => 'chromium-picolinate', 'research' => 34, 'rating' => 4.8],
            ['name' => 'Chromium Gummies', 'form' => 'Жевательные', 'price' => 9500, 'nutrient' => 'chromium-picolinate', 'research' => 24, 'rating' => 4.5],
            ['name' => 'Chromium + Vitamin C', 'form' => 'Капсулы', 'price' => 11000, 'nutrient' => 'chromium-picolinate', 'research' => 30, 'rating' => 4.6],
            ['name' => 'Chromium Blood Sugar Formula', 'form' => 'Капсулы', 'price' => 21000, 'nutrient' => 'chromium-picolinate', 'research' => 45, 'rating' => 4.9],

            // Витамин A
            ['name' => 'Vitamin A 10000 IU', 'form' => 'Капсулы', 'price' => 5500, 'nutrient' => 'vitamin-a', 'research' => 37, 'rating' => 4.6],
            ['name' => 'Beta-Carotene', 'form' => 'Капсулы', 'price' => 6500, 'nutrient' => 'vitamin-a', 'research' => 35, 'rating' => 4.7],
            ['name' => 'Vitamin A + D + E', 'form' => 'Капсулы', 'price' => 9000, 'nutrient' => 'vitamin-a', 'research' => 48, 'rating' => 4.8],

            // Витамин C
            ['name' => 'Vitamin C 1000mg', 'form' => 'Таблетки', 'price' => 4500, 'nutrient' => 'vitamin-c', 'research' => 52, 'rating' => 4.7],
            ['name' => 'Liposomal Vitamin C', 'form' => 'Жидкость', 'price' => 15000, 'nutrient' => 'vitamin-c', 'research' => 58, 'rating' => 4.9],
            ['name' => 'Vitamin C + Zinc', 'form' => 'Таблетки', 'price' => 5500, 'nutrient' => 'vitamin-c', 'research' => 64, 'rating' => 4.8],
            ['name' => 'Vitamin C + Rosehip', 'form' => 'Капсулы', 'price' => 6000, 'nutrient' => 'vitamin-c', 'research' => 54, 'rating' => 4.7],

            // Витамин D3
            ['name' => 'Vitamin D3 1000 IU', 'form' => 'Капсулы', 'price' => 3500, 'nutrient' => 'vitamin-d3', 'research' => 45, 'rating' => 4.7],
            ['name' => 'Vitamin D3 2000 IU', 'form' => 'Капсулы', 'price' => 4500, 'nutrient' => 'vitamin-d3', 'research' => 45, 'rating' => 4.7],
            ['name' => 'Vitamin D3 5000 IU', 'form' => 'Капсулы', 'price' => 6500, 'nutrient' => 'vitamin-d3', 'research' => 45, 'rating' => 4.8],
            ['name' => 'Vitamin D3 + K2', 'form' => 'Капсулы', 'price' => 11000, 'nutrient' => 'vitamin-d3', 'research' => 58, 'rating' => 4.9],
            ['name' => 'Vitamin D3 + Calcium', 'form' => 'Таблетки', 'price' => 7500, 'nutrient' => 'vitamin-d3', 'research' => 62, 'rating' => 4.8],

            // Витамин E
            ['name' => 'Vitamin E 400 IU', 'form' => 'Капсулы', 'price' => 5500, 'nutrient' => 'vitamin-e', 'research' => 28, 'rating' => 4.6],
            ['name' => 'Vitamin E Mixed Tocopherols', 'form' => 'Капсулы', 'price' => 8500, 'nutrient' => 'vitamin-e', 'research' => 32, 'rating' => 4.8],

            // Витамин K2
            ['name' => 'Vitamin K2 MK-7', 'form' => 'Капсулы', 'price' => 9500, 'nutrient' => 'vitamin-k2', 'research' => 24, 'rating' => 4.7],
            ['name' => 'Vitamin K2 + D3', 'form' => 'Капсулы', 'price' => 11000, 'nutrient' => 'vitamin-k2', 'research' => 36, 'rating' => 4.9],

            // Цинк
            ['name' => 'Zinc 25mg', 'form' => 'Таблетки', 'price' => 4500, 'nutrient' => 'zinc', 'research' => 47, 'rating' => 4.7],
            ['name' => 'Zinc Picolinate', 'form' => 'Капсулы', 'price' => 7000, 'nutrient' => 'zinc', 'research' => 50, 'rating' => 4.8],
            ['name' => 'Zinc + Vitamin C', 'form' => 'Таблетки', 'price' => 5500, 'nutrient' => 'zinc', 'research' => 58, 'rating' => 4.8],

            // Селен
            ['name' => 'Selenium 200mcg', 'form' => 'Таблетки', 'price' => 5000, 'nutrient' => 'selenium', 'research' => 31, 'rating' => 4.6],
            ['name' => 'Selenium + Vitamin E', 'form' => 'Капсулы', 'price' => 8000, 'nutrient' => 'selenium', 'research' => 38, 'rating' => 4.7],

            // Кальций
            ['name' => 'Calcium Citrate 500mg', 'form' => 'Таблетки', 'price' => 6000, 'nutrient' => 'calcium', 'research' => 51, 'rating' => 4.7],
            ['name' => 'Calcium + Vitamin D', 'form' => 'Таблетки', 'price' => 7000, 'nutrient' => 'calcium', 'research' => 62, 'rating' => 4.8],
            ['name' => 'Calcium + Magnesium + Zinc', 'form' => 'Таблетки', 'price' => 8500, 'nutrient' => 'calcium', 'research' => 58, 'rating' => 4.8],

            // Коллаген
            ['name' => 'Collagen Peptides', 'form' => 'Порошок', 'price' => 12000, 'nutrient' => 'collagen', 'research' => 38, 'rating' => 4.8],
            ['name' => 'Collagen + Vitamin C', 'form' => 'Капсулы', 'price' => 14000, 'nutrient' => 'collagen', 'research' => 42, 'rating' => 4.8],
            ['name' => 'Collagen + Hyaluronic Acid', 'form' => 'Капсулы', 'price' => 16000, 'nutrient' => 'collagen', 'research' => 40, 'rating' => 4.8],

            // Глюкозамин + Хондроитин
            ['name' => 'Glucosamine + Chondroitin', 'form' => 'Капсулы', 'price' => 13000, 'nutrient' => 'glucosamine-chondroitin', 'research' => 26, 'rating' => 4.7],
            ['name' => 'Triple Strength Joint Formula', 'form' => 'Капсулы', 'price' => 18000, 'nutrient' => 'glucosamine-chondroitin', 'research' => 32, 'rating' => 4.8],

            // Пробиотики
            ['name' => 'Probiotics 10 Billion CFU', 'form' => 'Капсулы', 'price' => 11000, 'nutrient' => 'probiotics', 'research' => 52, 'rating' => 4.8],
            ['name' => 'Probiotics 50 Billion CFU', 'form' => 'Капсулы', 'price' => 18000, 'nutrient' => 'probiotics', 'research' => 56, 'rating' => 4.9],
            ['name' => 'Probiotics + Prebiotics', 'form' => 'Капсулы', 'price' => 14500, 'nutrient' => 'probiotics', 'research' => 54, 'rating' => 4.8],

            // MSM
            ['name' => 'MSM 1000mg', 'form' => 'Таблетки', 'price' => 7500, 'nutrient' => 'msm', 'research' => 18, 'rating' => 4.6],
            ['name' => 'MSM + Glucosamine', 'form' => 'Капсулы', 'price' => 12000, 'nutrient' => 'msm', 'research' => 24, 'rating' => 4.7],
        ];

        $defaultImage = 'https://images.unsplash.com/photo-1607619056574-7b8d3ee536b2?w=800&h=800&fit=crop';

        foreach ($products as $index => $productData) {
            $nutrient = Nutrient::where('slug', $productData['nutrient'])->first();
            
            $slug = Str::slug($productData['name']);
            
            $descriptions = [
                'Научно обоснованная формула для поддержки здоровья. Клинически проверенные дозировки и высокое качество.',
                'Премиальная добавка с доказанной эффективностью. Подтверждена исследованиями и рекомендована специалистами.',
                'Высококачественная формула для оптимального здоровья. Сертифицированный продукт с гарантией качества.',
            ];

            $product = Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $productData['name'],
                    'slug' => $slug,
                    'form' => $productData['form'],
                    'description' => $descriptions[$index % 3],
                    'price' => $productData['price'],
                    'image_url' => $defaultImage,
                    'research_count' => $productData['research'],
                    'rating' => $productData['rating'],
                    'reviews_count' => rand(50, 300),
                ]
            );

            // Attach nutrient
            if ($nutrient) {
                $product->nutrients()->syncWithoutDetaching([$nutrient->id]);
            }

            // Attach random categories
            $categories = Category::inRandomOrder()->limit(rand(1, 2))->pluck('id');
            if ($categories->isNotEmpty()) {
                $product->categories()->syncWithoutDetaching($categories);
            }
        }
    }
}
