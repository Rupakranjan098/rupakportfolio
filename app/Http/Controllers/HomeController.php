<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Review;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Skill;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $settings = Setting::pluck('value', 'key');
        $services = Service::orderBy('sort_order')->get();
        $webProjects = Project::with('category')->where('type', 'web')->orderBy('sort_order')->get();
        $appProjects = Project::with('category')->where('type', 'app')->orderBy('sort_order')->get();
        $featuredProjects = Project::with('category')->where('is_featured', true)->orderBy('sort_order')->take(6)->get();
        if ($featuredProjects->isEmpty()) {
            $featuredProjects = Project::with('category')->orderBy('sort_order')->take(6)->get();
        }
        $skills = Skill::orderBy('sort_order')->get();
        $reviews = Review::where('is_active', true)->orderBy('sort_order')->get();

        $processSteps = [
            ['number' => '01', 'title' => 'Understand', 'description' => 'Clarify business goals, user needs, technical constraints, and success metrics before writing code.'],
            ['number' => '02', 'title' => 'Design', 'description' => 'Map user flows, wireframes, and high-contrast UI systems tailored for both web and mobile screens.'],
            ['number' => '03', 'title' => 'Develop', 'description' => 'Build clean, maintainable Laravel backends and fast, accessible frontends with Blade and Tailwind CSS.'],
            ['number' => '04', 'title' => 'Test', 'description' => 'Verify forms, edge cases, responsiveness, security rules, and performance across devices.'],
            ['number' => '05', 'title' => 'Launch', 'description' => 'Deploy to production with SEO metadata, sitemaps, and monitoring ready for real users.'],
        ];

        return view('pages.home', compact(
            'settings',
            'services',
            'webProjects',
            'appProjects',
            'featuredProjects',
            'skills',
            'reviews',
            'processSteps'
        ));
    }
}
