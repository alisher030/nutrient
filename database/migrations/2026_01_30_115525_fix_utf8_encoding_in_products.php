<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Get all products
        $products = DB::table('products')->get();
        
        // Text fields to clean
        $textFields = [
            'name',
            'slug',
            'form',
            'category_type',
            'description',
            'why_important',
            'key_functions',
            'sources',
            'food_sources',
            'safety_risks',
            'synergies',
            'scientific_conclusion',
            'image_url',
        ];
        
        foreach ($products as $product) {
            $updates = [];
            
            foreach ($textFields as $field) {
                if (isset($product->$field) && is_string($product->$field)) {
                    // Remove invalid UTF-8 characters
                    $cleaned = mb_convert_encoding($product->$field, 'UTF-8', 'UTF-8');
                    
                    // Only update if changed
                    if ($cleaned !== $product->$field) {
                        $updates[$field] = $cleaned;
                    }
                }
            }
            
            // Update if there are any changes
            if (!empty($updates)) {
                DB::table('products')
                    ->where('id', $product->id)
                    ->update($updates);
            }
        }
        
        // Also fix categories
        $categories = DB::table('categories')->get();
        
        foreach ($categories as $category) {
            $updates = [];
            
            if (isset($category->name) && is_string($category->name)) {
                $cleaned = mb_convert_encoding($category->name, 'UTF-8', 'UTF-8');
                if ($cleaned !== $category->name) {
                    $updates['name'] = $cleaned;
                }
            }
            
            if (isset($category->description) && is_string($category->description)) {
                $cleaned = mb_convert_encoding($category->description, 'UTF-8', 'UTF-8');
                if ($cleaned !== $category->description) {
                    $updates['description'] = $cleaned;
                }
            }
            
            if (!empty($updates)) {
                DB::table('categories')
                    ->where('id', $category->id)
                    ->update($updates);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No need to reverse this fix
    }
};
