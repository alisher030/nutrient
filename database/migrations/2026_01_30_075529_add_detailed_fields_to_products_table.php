<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->text('category_type')->nullable()->after('slug')->comment('Тип/категория БАДа');
            $table->text('why_important')->nullable()->after('description')->comment('Почему важно для организма');
            $table->text('key_functions')->nullable()->after('why_important')->comment('Ключевые функции');
            $table->text('sources')->nullable()->after('key_functions')->comment('Источник (PubMed/PMC)');
            $table->text('food_sources')->nullable()->after('sources')->comment('Источники поступления');
            $table->text('safety_risks')->nullable()->after('food_sources')->comment('Безопасность и риски');
            $table->text('synergies')->nullable()->after('safety_risks')->comment('Синергии и взаимодействия');
            $table->text('scientific_conclusion')->nullable()->after('synergies')->comment('Краткий научный вывод');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'category_type',
                'why_important',
                'key_functions',
                'sources',
                'food_sources',
                'safety_risks',
                'synergies',
                'scientific_conclusion',
            ]);
        });
    }
};
