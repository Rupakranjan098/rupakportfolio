<?php

namespace Database\Seeders;

use App\Models\Review;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $reviews = [
            [
                'name' => 'Aarav Sharma',
                'role' => 'Founder, BookHub',
                'quote' => 'Rupak delivered our Android app on schedule with a clean UI and rock-solid performance. Communication was effortless from day one.',
                'rating' => 5,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Priya Nair',
                'role' => 'Owner, GreenLeaf Nursery',
                'quote' => 'Our new website looks modern, loads fast on mobile, and immediately increased customer inquiries. Highly recommended!',
                'rating' => 5,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Vikram Patel',
                'role' => 'Director, ProGst Retail',
                'quote' => 'The GST billing and inventory workflow Rupak built saved our team hours every week. Clean code and great attention to detail.',
                'rating' => 5,
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($reviews as $review) {
            Review::updateOrCreate(['name' => $review['name'], 'role' => $review['role']], $review);
        }
    }
}
