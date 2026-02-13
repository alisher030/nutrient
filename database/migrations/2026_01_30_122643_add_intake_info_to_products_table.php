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
        Schema::table('products', function (Blueprint $table) {
            $table->string('dosage')->nullable()->after('price')->comment('Рекомендуемая дозировка');
            $table->string('time_of_day')->nullable()->after('dosage')->comment('Время приема (Утро/День/Вечер)');
            $table->string('intake_notes')->nullable()->after('time_of_day')->comment('Примечания (Натощак/До еды/После еды)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['dosage', 'time_of_day', 'intake_notes']);
        });
    }
};
