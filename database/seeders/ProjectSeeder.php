<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $webApps = Category::where('slug', 'backend')->first() ?? Category::firstOrFail();
        $webDesign = Category::where('slug', 'frontend')->first() ?? $webApps;
        $mobileApps = Category::where('slug', 'app')->first() ?? $webApps;

        $projects = [
            // Web Projects
            [
                'category_id' => $webApps->id,
                'title' => 'Library Management System',
                'slug' => 'library-management-system',
                'type' => 'web',
                'short_description' => 'Full-featured library catalog, member management, and book issue/return tracking system.',
                'description' => 'A comprehensive Library Management System built to streamline book inventory, member registrations, issue/return workflows, and overdue tracking with role-based access.',
                'tech_stack' => ['Laravel', 'PHP', 'MySQL', 'Tailwind CSS'],
                'github_url' => 'https://github.com/Rupakranjan098/library-management',
                'live_url' => null,
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'category_id' => $webApps->id,
                'title' => 'GST Bill',
                'slug' => 'gst-bill',
                'type' => 'web',
                'short_description' => 'Automated GST invoice calculator and billing service for small businesses.',
                'description' => 'A fast GST billing and tax calculation service supporting CGST, SGST, IGST breakdowns, itemised invoicing, and clean printable summaries.',
                'tech_stack' => ['PHP', 'Laravel', 'MySQL', 'JavaScript'],
                'github_url' => 'https://github.com/Rupakranjan098/GstCalculatorService',
                'live_url' => null,
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'category_id' => $webApps->id,
                'title' => 'Harlan Portal',
                'slug' => 'harlan-portal',
                'type' => 'web',
                'short_description' => 'Centralized web portal for operations, user management, and reporting.',
                'description' => 'Harlan Portal provides an organized dashboard for managing internal workflows, user roles, and real-time operational records.',
                'tech_stack' => ['Laravel', 'Blade', 'MySQL', 'Tailwind CSS'],
                'github_url' => 'https://github.com/Rupakranjan098/harlan-portal',
                'live_url' => null,
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'category_id' => $webDesign->id,
                'title' => 'Nursery Demo',
                'slug' => 'nursery-demo',
                'type' => 'web',
                'short_description' => 'Modern plant nursery storefront and showcase with clean botanical aesthetics.',
                'description' => 'A responsive plant nursery demo website featuring curated plant collections, care highlights, and a conversion-focused layout.',
                'tech_stack' => ['HTML5', 'CSS3', 'JavaScript', 'Tailwind CSS'],
                'github_url' => null,
                'live_url' => 'https://demo-plant-bekd.vercel.app/',
                'is_featured' => false,
                'sort_order' => 4,
            ],
            [
                'category_id' => $webDesign->id,
                'title' => 'Coaching Centre Demo',
                'slug' => 'coaching-centre-demo',
                'type' => 'web',
                'short_description' => 'Academic coaching institute landing page with course tracks and inquiry flow.',
                'description' => 'A high-clarity landing page designed for a coaching centre, highlighting batch schedules, faculty credentials, and student enrollment.',
                'tech_stack' => ['HTML5', 'CSS3', 'Tailwind CSS', 'JavaScript'],
                'github_url' => null,
                'live_url' => 'https://coaching-centre-demo-page.vercel.app/',
                'is_featured' => false,
                'sort_order' => 5,
            ],
            [
                'category_id' => $webApps->id,
                'title' => 'Water Delivery',
                'slug' => 'water-delivery',
                'type' => 'web',
                'short_description' => 'Water jar & tanker delivery ordering and subscription management web app.',
                'description' => 'A practical web application for local water delivery services to manage daily orders, recurring schedules, and customer deliveries.',
                'tech_stack' => ['PHP', 'Laravel', 'MySQL', 'JavaScript'],
                'github_url' => 'https://github.com/Rupakranjan098/demo-water',
                'live_url' => null,
                'is_featured' => false,
                'sort_order' => 6,
            ],
            [
                'category_id' => $webDesign->id,
                'title' => 'E-Commerce Store',
                'slug' => 'e-commerce-store',
                'type' => 'web',
                'short_description' => 'Editorial e-commerce landing page UI/UX concept with bold product framing.',
                'description' => 'An e-commerce landing page design concept focused on strong visual hierarchy, product discovery, and seamless checkout cues.',
                'tech_stack' => ['UX/UI Design', 'Figma', 'Web Design'],
                'github_url' => null,
                'live_url' => 'https://dribbble.com/shots/27518611-Landing-page',
                'is_featured' => false,
                'sort_order' => 7,
            ],
            [
                'category_id' => $webDesign->id,
                'title' => 'LUMIA Landing Page',
                'slug' => 'lumia-landing-page',
                'type' => 'web',
                'short_description' => 'LUMIA Glow Naturally — skincare brand landing page UI/UX design.',
                'description' => 'A clean, natural-toned brand landing page concept for LUMIA skincare, balancing editorial typography with product storytelling.',
                'tech_stack' => ['UX/UI Design', 'Landing Pages', 'Web Design'],
                'github_url' => null,
                'live_url' => 'https://dribbble.com/shots/27527395-LUMIA-Glow-Naturally',
                'is_featured' => false,
                'sort_order' => 8,
            ],

            // App Projects
            [
                'category_id' => $mobileApps->id,
                'title' => 'My BookHub',
                'slug' => 'my-bookhub',
                'type' => 'app',
                'short_description' => 'Published Android app for discovering, organizing, and reading books.',
                'description' => 'My BookHub is a mobile application available on Google Play Store, built to help readers browse, save, and manage their personal book collections effortlessly.',
                'tech_stack' => ['Mobile App', 'Android', 'REST API'],
                'github_url' => null,
                'live_url' => 'https://play.google.com/store/apps/details?id=com.bookhub.user',
                'is_featured' => true,
                'sort_order' => 9,
            ],
            [
                'category_id' => $mobileApps->id,
                'title' => 'ProGst',
                'slug' => 'progst',
                'type' => 'app',
                'short_description' => 'Mobile GST billing and inventory management app for retail & wholesale.',
                'description' => 'ProGst brings GST-compliant invoicing, stock tracking, and quick bill generation to mobile devices for small and medium businesses.',
                'tech_stack' => ['Mobile App', 'GST Billing', 'Inventory'],
                'github_url' => 'https://github.com/Rupakranjan098/mobile',
                'live_url' => null,
                'is_featured' => true,
                'sort_order' => 10,
            ],
            [
                'category_id' => $mobileApps->id,
                'title' => 'Fitness App',
                'slug' => 'fitness-app',
                'type' => 'app',
                'short_description' => 'EvoFit — workout tracking, routines, and daily fitness progress mobile app.',
                'description' => 'EvoFit is a mobile fitness companion for logging workouts, tracking daily activity goals, and staying consistent with structured routines.',
                'tech_stack' => ['Mobile App', 'React', 'JavaScript'],
                'github_url' => 'https://github.com/Rupakranjan098/evofit',
                'live_url' => null,
                'is_featured' => true,
                'sort_order' => 11,
            ],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(['slug' => $project['slug']], $project);
        }
    }
}
