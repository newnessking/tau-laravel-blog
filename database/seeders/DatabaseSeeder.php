<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create demonstration users
        $author = User::firstOrCreate(
            ['email' => 'author@example.com'],
            [
                'name' => 'Alex Morgan',
                'password' => Hash::make('DemoBlog2027!'),
                'email_verified_at' => now(),
            ]
        );

        $reader = User::firstOrCreate(
            ['email' => 'reader@example.com'],
            [
                'name' => 'Jordan Smith',
                'password' => Hash::make('DemoBlog2027!'),
                'email_verified_at' => now(),
            ]
        );

        // Create categories
        $technology = Category::firstOrCreate(
            ['slug' => 'technology'],
            ['name' => 'Technology']
        );

        $education = Category::firstOrCreate(
            ['slug' => 'education'],
            ['name' => 'Education']
        );

        $lifestyle = Category::firstOrCreate(
            ['slug' => 'lifestyle'],
            ['name' => 'Lifestyle']
        );

        $career = Category::firstOrCreate(
            ['slug' => 'career'],
            ['name' => 'Career']
        );

        // Sample articles
        $articles = [
            [
                'category_id' => $technology->id,
                'title' => 'The Future of Artificial Intelligence',
                'slug' => 'demo-future-of-artificial-intelligence',
                'body' => 'Artificial intelligence is transforming the way we learn, work and communicate. From intelligent assistants to automated systems, AI continues to create new opportunities for innovation. Students can prepare for this future by developing technical skills, critical thinking and creativity.',
            ],
            [
                'category_id' => $education->id,
                'title' => 'Learning Beyond the Classroom',
                'slug' => 'demo-learning-beyond-the-classroom',
                'body' => 'Education goes beyond attending lectures and passing examinations. Personal projects, online courses and practical experiences help students develop valuable skills. Continuous learning is essential for personal and professional growth.',
            ],
            [
                'category_id' => $lifestyle->id,
                'title' => 'Building Productive Daily Habits',
                'slug' => 'demo-building-productive-daily-habits',
                'body' => 'Productivity begins with small and consistent actions. Creating a daily schedule, setting realistic goals and avoiding unnecessary distractions can improve academic performance and personal wellbeing.',
            ],
            [
                'category_id' => $technology->id,
                'title' => 'Why Every Developer Should Learn Git',
                'slug' => 'demo-why-developers-should-learn-git',
                'body' => 'Git is an essential version control system for software developers. It helps developers track changes, collaborate with others and maintain a reliable history of their projects. Learning Git and GitHub is an important step towards professional software development.',
            ],
            [
                'category_id' => $career->id,
                'title' => 'Preparing for Your First Tech Job',
                'slug' => 'demo-preparing-for-your-first-tech-job',
                'body' => 'Building a strong portfolio is one of the best ways to demonstrate your abilities. Students should focus on practical projects, communication skills and problem-solving. Internships and professional networking can also provide valuable career opportunities.',
            ],
            [
                'category_id' => $education->id,
                'title' => 'The Importance of Time Management',
                'slug' => 'demo-importance-of-time-management',
                'body' => 'Effective time management helps students balance academic responsibilities and personal activities. Prioritising important tasks and breaking large assignments into smaller steps can reduce stress and improve results.',
            ],
        ];

        foreach ($articles as $index => $article) {
            $post = Post::firstOrCreate(
                ['slug' => $article['slug']],
                [
                    'user_id' => $author->id,
                    'category_id' => $article['category_id'],
                    'title' => $article['title'],
                    'body' => $article['body'],
                    'status' => 'published',
                    'published_at' => now()->subDays($index),
                ]
            );

            // Create a sample comment for each article
            Comment::firstOrCreate([
                'post_id' => $post->id,
                'user_id' => $reader->id,
                'body' => 'Great article! Thank you for sharing these insights.',
            ]);
        }

        // Create a draft to demonstrate publication control
        Post::firstOrCreate(
            ['slug' => 'demo-upcoming-software-development-article'],
            [
                'user_id' => $author->id,
                'category_id' => $technology->id,
                'title' => 'Upcoming Software Development Article',
                'body' => 'This article is still being prepared and has not been published.',
                'status' => 'draft',
                'published_at' => null,
            ]
        );
    }
}