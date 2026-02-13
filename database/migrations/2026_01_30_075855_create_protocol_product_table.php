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
        Schema::create('protocol_product', function (Blueprint $table) {
            $table->id();
            $table->foreignId('protocol_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->integer('order')->default(0)->comment('Порядок товара в протоколе');
            $table->string('dosage')->nullable()->comment('Дозировка');
            $table->string('time_of_day')->nullable()->comment('Время приема');
            $table->text('notes')->nullable()->comment('Примечания');
            $table->timestamps();
            
            $table->unique(['protocol_id', 'product_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('protocol_product');
    }
};
