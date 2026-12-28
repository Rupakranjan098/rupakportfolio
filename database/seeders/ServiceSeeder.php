<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title' => 'UX/UI Design',
                'slug' => 'ux-ui-design',
                'description' => 'User-centered interfaces, wireframes, and design systems crafted for clarity, speed, and conversion.',
                'icon' => 'palette',
                'sort_order' => 1,
            ],
            [
                'title' => 'Web Applications',
                'slug' => 'web-applications',
                'description' => 'Full-stack Laravel & MySQL web applications with clean architecture, authentication, and scalable APIs.',
                'icon' => 'code',
                'sort_order' => 2,
            ],
            [
                'title' => 'Frontend Development',
                'slug' => 'frontend-development',
                'description' => 'Responsive, accessible, and fast interfaces built with Tailwind CSS, Blade, and modern JavaScript.',
                'icon' => 'layout',
                'sort_order' => 3,
            ],
            [
                'title' => 'Mobile Apps',
                'slug' => 'mobile-apps',
                'description' => 'Cross-platform and Android mobile applications focused on smooth performance and everyday utility.',
                'icon' => 'smartphone',
                'sort_order' => 4,
            ],
            [
                'title' => 'Web Design',
                'slug' => 'web-design',
                'description' => 'Distinctive brand websites with strong typography, purposeful motion, and memorable visual hierarchy.',
                'icon' => 'sparkles',
                'sort_order' => 5,
            ],
            [
                'title' => 'Landing Pages',
                'slug' => 'landing-pages',
                'description' => 'High-converting product and campaign landing pages engineered for speed, SEO, and clear storytelling.',
                'icon' => 'rocket',
                'sort_order' => 6,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['slug' => $service['slug']], $service);
        }
    }
}
