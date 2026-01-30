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
        Schema::create('nutrients', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Название (Магний, Витамин C)');
            $table->string('slug')->unique();
            $table->text('description')->nullable()->comment('Описание');
            $table->text('benefits')->nullable()->comment('Информация о полезности');
            $table->text('usage')->nullable()->comment('Информация о применении');
            $table->text('sources')->nullable()->comment('Где содержится');
            $table->string('icon')->nullable();
            $table->string('color')->default('#22c55e');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nutrients');
    }
};
