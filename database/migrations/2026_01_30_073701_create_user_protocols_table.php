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
        Schema::create('user_protocols', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('gradient_from')->default('#10B981');
            $table->string('gradient_to')->default('#14B8A6');
            $table->string('icon')->default('layers');
            $table->timestamps();
        });

        Schema::create('user_protocol_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_protocol_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->integer('order')->default(0);
            $table->timestamps();

            $table->unique(['user_protocol_id', 'product_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_protocol_products');
        Schema::dropIfExists('user_protocols');
    }
};
