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
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->integer('height')->nullable()->comment('Рост в см');
            $table->decimal('weight', 5, 2)->nullable()->comment('Вес в кг');
            $table->integer('age')->nullable()->comment('Возраст');
            $table->enum('gender', ['male', 'female', 'other'])->nullable()->comment('Пол');
            $table->text('goals')->nullable()->comment('Цели пользователя');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};
