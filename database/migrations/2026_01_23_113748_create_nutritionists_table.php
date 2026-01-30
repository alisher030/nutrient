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
        Schema::create('nutritionists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('full_name');
            $table->string('specialization')->nullable();
            $table->text('bio')->nullable()->comment('Биография');
            $table->text('education')->nullable()->comment('Образование');
            $table->text('certifications')->nullable()->comment('Сертификаты');
            $table->integer('experience_years')->default(0)->comment('Опыт работы (лет)');
            $table->integer('followers_count')->default(0);
            $table->integer('posts_count')->default(0);
            $table->boolean('is_verified')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nutritionists');
    }
};
