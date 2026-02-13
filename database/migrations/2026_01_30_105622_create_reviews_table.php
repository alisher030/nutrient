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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->integer('rating')->unsigned()->comment('Рейтинг от 1 до 5');
            $table->text('comment')->nullable()->comment('Текст отзыва');
            $table->boolean('is_verified_purchase')->default(false)->comment('Подтвержденная покупка');
            $table->timestamps();
            
            // Индексы
            $table->index(['product_id', 'created_at']);
            $table->index('user_id');
            
            // Уникальность - один пользователь может оставить только один отзыв на товар
            $table->unique(['user_id', 'product_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
