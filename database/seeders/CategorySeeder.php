<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    protected array $categories = [
        [
            'name' => 'The Word',
            'description' => 'Teaching about the Word of God',
        ],
        [
            'name' => 'Faith',
            'description' => 'Articles about living by faith',
        ],
        [
            'name' => 'Your Identity',
            'description' => 'Discovering your identity in Christ',
        ],
        [
            'name' => 'Love',
            'description' => 'Understanding God\'s love and loving others',
        ],
        [
            'name' => 'Wisdom',
            'description' => 'Biblical wisdom for daily living',
        ],
        [
            'name' => 'The Kingdom',
            'description' => 'Teaching about God\'s Kingdom',
        ],
    ];

    public function run(): void
    {
        foreach ($this->categories as $categoryData) {
            Category::create([
                'name' => $categoryData['name'],
                'slug' => Str::slug($categoryData['name']),
                'description' => $categoryData['description'],
            ]);
        }

        $this->command->info('✅ Categories seeded successfully!');
    }
}
