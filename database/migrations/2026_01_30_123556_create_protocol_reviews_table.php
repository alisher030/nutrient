<?php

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
        Schema::create('protocol_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_protocol_id')->constrained()->onDelete('cascade');
            $table->integer('rating')->unsigned()->comment('Рейтинг от 1 до 5');
            $table->text('comment')->nullable()->comment('Текст отзыва');
            $table->timestamps();
            
            // Индексы
            $table->index(['user_protocol_id', 'created_at']);
            $table->index('user_id');
            
            // Уникальность - один пользователь может оставить только один отзыв на протокол
            $table->unique(['user_id', 'user_protocol_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('protocol_reviews');
    }
};
