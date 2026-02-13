<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Recalculate comments_count for all posts
        DB::statement('
            UPDATE posts
            SET comments_count = (
                SELECT COUNT(*)
                FROM comments
                WHERE comments.post_id = posts.id
            )
        ');

        // Recalculate likes_count for all posts
        DB::statement('
            UPDATE posts
            SET likes_count = (
                SELECT COUNT(*)
                FROM post_likes
                WHERE post_likes.post_id = posts.id
            )
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No need to reverse this fix
    }
};
