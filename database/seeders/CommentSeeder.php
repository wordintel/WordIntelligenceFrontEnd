<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    protected array $comments = [
        [
            'user_email' => 'oluwarotimi@example.com',
            'listing_title' => 'I\'ll Never Leave You',
            'content' => "I can't express how much this blog post has impacted my walk with Christ. It opened my eyes to things I hadn't fully understood before, and now I feel more grounded in my faith. God bless you for sharing this wisdom!",
        ],
        [
            'user_email' => 'blessing@example.com',
            'listing_title' => 'His Blood Washes White as Snow',
            'content' => "This message came at the right time. I've been struggling with guilt from past mistakes, and reading about how Jesus' blood washes us white as snow has brought me so much peace. Thank you for this timely word!",
        ],
        [
            'user_email' => 'david@example.com',
            'listing_title' => 'Seated Far Above',
            'content' => "The revelation about our position in Christ being 'far above' has changed how I pray. I'm no longer begging God but declaring His will from a place of authority. This is revolutionary!",
        ],
        [
            'user_email' => 'user@user.com',
            'listing_title' => 'Faith is Our Delivery',
            'content' => "I needed to hear this today. My faith has been weak lately, but understanding that faith is the delivery system for God's promises has encouraged me to trust Him more. Thank you!",
        ],
        [
            'user_email' => 'oluwarotimi@example.com',
            'listing_title' => 'Scoop of Love',
            'content' => "The analogy of love being like ice cream we scoop out and share is so practical! I'm challenged to show more love in practical ways to those around me. Great teaching!",
        ],
        [
            'user_email' => 'blessing@example.com',
            'listing_title' => 'We Have A Vineyard To Dress',
            'content' => "This is a wake-up call. I've been so busy with church activities that I've neglected my personal time with God. Time to tend my own vineyard first. Thank you for this reminder!",
        ],
    ];

    public function run(): void
    {
        $users = User::all()->keyBy('email');
        $listings = Listing::all()->keyBy('title');

        foreach ($this->comments as $commentData) {
            $user = $users[$commentData['user_email']];
            $listing = $listings[$commentData['listing_title']];

            Comment::create([
                'user_id' => $user->id,
                'listing_id' => $listing->id,
                'parent_id' => null,
                'content' => $commentData['content'],
                'created_at' => now()->subDays(rand(1, 30)),
                'updated_at' => now()->subDays(rand(1, 30)),
            ]);

            // Update listing comments count
            $listing->increment('comments_count');
        }

        // Add some replies to comments
        $parentComment = Comment::first();
        if ($parentComment) {
            Comment::create([
                'user_id' => $users['user@user.com']->id,
                'listing_id' => $parentComment->listing_id,
                'parent_id' => $parentComment->id,
                'content' => "I completely agree with you, Oluwarotimi! This post has been life-changing for me too.",
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ]);

            // Update parent listing comments count
            $parentComment->listing->increment('comments_count');
        }

        $this->command->info('✅ Comments seeded successfully!');
    }
}
