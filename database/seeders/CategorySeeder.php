<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'AI Automation', 'slug' => 'ai-automation', 'type' => 'web', 'sort_order' => 1],
            ['name' => 'App', 'slug' => 'app', 'type' => 'app', 'sort_order' => 2],
            ['name' => 'SaaS', 'slug' => 'saas', 'type' => 'web', 'sort_order' => 3],
            ['name' => 'Frontend', 'slug' => 'frontend', 'type' => 'web', 'sort_order' => 4],
            ['name' => 'Backend', 'slug' => 'backend', 'type' => 'web', 'sort_order' => 5],
            ['name' => '3D Web', 'slug' => '3d-web', 'type' => 'web', 'sort_order' => 6],
            ['name' => 'Software/Application', 'slug' => 'software-application', 'type' => 'web', 'sort_order' => 7],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
