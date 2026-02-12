<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Posts indexes
        Schema::table('posts', function (Blueprint $table) {
            if (!$this->indexExists('posts', 'posts_user_created_index')) {
                $table->index(['user_id', 'created_at'], 'posts_user_created_index');
            }
            if (!$this->indexExists('posts', 'posts_created_at_index')) {
                $table->index('created_at', 'posts_created_at_index');
            }
        });

        // Likes indexes - skip if already exists from foreign key
        if (!$this->indexExists('likes', 'likes_post_id_index') && !$this->indexExists('likes', 'likes_post_id_foreign')) {
            Schema::table('likes', function (Blueprint $table) {
                $table->index('post_id', 'likes_post_id_index');
            });
        }

        // Comments indexes
        Schema::table('comments', function (Blueprint $table) {
            if (!$this->indexExists('comments', 'comments_post_created_index')) {
                $table->index(['post_id', 'created_at'], 'comments_post_created_index');
            }
            if (!$this->indexExists('comments', 'comments_user_id_index') && !$this->indexExists('comments', 'comments_user_id_foreign')) {
                $table->index('user_id', 'comments_user_id_index');
            }
        });

        // Follows indexes
        if (!$this->indexExists('follows', 'follows_following_id_index') && !$this->indexExists('follows', 'follows_following_id_foreign')) {
            Schema::table('follows', function (Blueprint $table) {
                $table->index('following_id', 'follows_following_id_index');
            });
        }
    }

    /**
     * Check if an index exists on a table
     */
    private function indexExists(string $table, string $indexName): bool
    {
        $indexes = DB::select("SHOW INDEX FROM {$table} WHERE Key_name = ?", [$indexName]);
        return count($indexes) > 0;
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            if ($this->indexExists('posts', 'posts_user_created_index')) {
                $table->dropIndex('posts_user_created_index');
            }
            if ($this->indexExists('posts', 'posts_created_at_index')) {
                $table->dropIndex('posts_created_at_index');
            }
        });

        if ($this->indexExists('likes', 'likes_post_id_index')) {
            Schema::table('likes', function (Blueprint $table) {
                $table->dropIndex('likes_post_id_index');
            });
        }

        Schema::table('comments', function (Blueprint $table) {
            if ($this->indexExists('comments', 'comments_post_created_index')) {
                $table->dropIndex('comments_post_created_index');
            }
            if ($this->indexExists('comments', 'comments_user_id_index')) {
                $table->dropIndex('comments_user_id_index');
            }
        });

        if ($this->indexExists('follows', 'follows_following_id_index')) {
            Schema::table('follows', function (Blueprint $table) {
                $table->dropIndex('follows_following_id_index');
            });
        }
    }
};
