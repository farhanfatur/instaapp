<?php

namespace App\Console\Commands;

use App\Models\Post;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SyncCounterCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-counter-cache';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync counter cache columns with actual counts from database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Syncing counter cache...');

        // Sync posts likes_count and comments_count
        $this->info('Syncing posts counters...');
        DB::statement('
            UPDATE posts SET 
                likes_count = (SELECT COUNT(*) FROM likes WHERE likes.post_id = posts.id),
                comments_count = (SELECT COUNT(*) FROM comments WHERE comments.post_id = posts.id)
        ');

        // Sync users posts_count, followers_count, following_count
        $this->info('Syncing users counters...');
        DB::statement('
            UPDATE users SET 
                posts_count = (SELECT COUNT(*) FROM posts WHERE posts.user_id = users.id),
                followers_count = (SELECT COUNT(*) FROM follows WHERE follows.following_id = users.id),
                following_count = (SELECT COUNT(*) FROM follows WHERE follows.follower_id = users.id)
        ');

        $this->info('Counter cache synced successfully!');
        
        // Show stats
        $postsCount = Post::count();
        $usersCount = User::count();
        $this->table(
            ['Table', 'Records Updated'],
            [
                ['posts', $postsCount],
                ['users', $usersCount],
            ]
        );

        return Command::SUCCESS;
    }
}
