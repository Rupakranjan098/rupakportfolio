<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $projects = Project::orderBy('updated_at', 'desc')->get();

        return response()
            ->view('sitemap', compact('projects'))
            ->header('Content-Type', 'application/xml');
    }
}
