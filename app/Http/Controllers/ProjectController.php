<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $settings = Setting::pluck('value', 'key');
        $categories = Category::orderBy('sort_order')->get();

        $query = Project::with('category')->orderBy('sort_order');

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->string('category')));
        }

        if ($request->filled('type') && in_array($request->string('type'), ['web', 'app'], true)) {
            $query->where('type', $request->string('type'));
        }

        $projects = $query->get();

        return view('pages.projects.index', compact('settings', 'categories', 'projects'));
    }

    public function show(Project $project): View
    {
        $settings = Setting::pluck('value', 'key');
        $project->load('category');
        $relatedProjects = Project::with('category')
            ->where('id', '!=', $project->id)
            ->where('type', $project->type)
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        return view('pages.projects.show', compact('settings', 'project', 'relatedProjects'));
    }
}
