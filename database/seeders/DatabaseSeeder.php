<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Post;
use App\Models\Comment;
use App\Models\Like;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create demo users
        $users = [
            [
                'name' => 'John Doe',
                'username' => 'johndoe',
                'email' => 'john@example.com',
                'password' => Hash::make('password'),
                'bio' => '📸 Photography enthusiast | 🌍 Travel lover',
            ],
            [
                'name' => 'Jane Smith',
                'username' => 'janesmith',
                'email' => 'jane@example.com',
                'password' => Hash::make('password'),
                'bio' => '☕ Coffee addict | 🎨 Designer',
            ],
            [
                'name' => 'Demo User',
                'username' => 'demo',
                'email' => 'demo@example.com',
                'password' => Hash::make('password'),
                'bio' => 'This is a demo account. Feel free to explore!',
            ],
        ];

        foreach ($users as $userData) {
            User::create($userData);
        }

        // Create some follows
        $john = User::where('username', 'johndoe')->first();
        $jane = User::where('username', 'janesmith')->first();
        $demo = User::where('username', 'demo')->first();

        $john->following()->attach([$jane->id, $demo->id]);
        $jane->following()->attach([$john->id]);
        $demo->following()->attach([$john->id, $jane->id]);

        // Create demo posts with placeholder images
        $posts = [
            ['user' => $john, 'caption' => 'Beautiful sunset at the beach! 🌅 #nature #photography'],
            ['user' => $jane, 'caption' => 'My morning coffee ☕ Perfect start to the day!'],
            ['user' => $demo, 'caption' => 'Welcome to InstaApp! 🎉'],
            ['user' => $john, 'caption' => 'Exploring the mountains 🏔️ #adventure'],
            ['user' => $jane, 'caption' => 'New design project completed! 🎨'],
        ];

        foreach ($posts as $index => $postData) {
            $post = Post::create([
                'user_id' => $postData['user']->id,
                'caption' => $postData['caption'],
                'image' => 'demo/post-' . ($index + 1) . '.jpg',
                'visibility' => 'public',
            ]);

            // Add some likes
            $likers = User::inRandomOrder()->limit(rand(1, 3))->pluck('id');
            foreach ($likers as $likerId) {
                Like::create(['user_id' => $likerId, 'post_id' => $post->id]);
            }

            // Add some comments
            if ($index < 3) {
                Comment::create([
                    'user_id' => User::inRandomOrder()->first()->id,
                    'post_id' => $post->id,
                    'body' => ['Great shot! 📸', 'Love this! ❤️', 'Amazing! 🔥'][rand(0, 2)],
                ]);
            }
        }

        echo "Demo data created successfully!\n";
        echo "Login credentials:\n";
        echo "- demo@example.com / password\n";
        echo "- john@example.com / password\n";
        echo "- jane@example.com / password\n";
    }
}

