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
        Schema::table('favorites', function (Blueprint $table) {
            $table->enum('time_of_day', ['morning', 'lunch', 'evening'])->nullable()->after('product_id');
            $table->string('dosage')->nullable()->after('time_of_day');
            $table->string('intake_condition')->nullable()->after('dosage'); // натощак, во время еды, перед сном
            $table->integer('total_quantity')->nullable()->after('intake_condition'); // всего капсул в упаковке
            $table->integer('remaining_quantity')->nullable()->after('total_quantity'); // осталось капсул
            $table->boolean('completed_today')->default(false)->after('remaining_quantity');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('favorites', function (Blueprint $table) {
            $table->dropColumn([
                'time_of_day',
                'dosage',
                'intake_condition',
                'total_quantity',
                'remaining_quantity',
                'completed_today',
            ]);
        });
    }
};
