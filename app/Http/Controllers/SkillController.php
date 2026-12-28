<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Skill;
use Illuminate\View\View;

class SkillController extends Controller
{
    public function index(): View
    {
        $settings = Setting::pluck('value', 'key');
        $skills = Skill::orderBy('sort_order')->get()->groupBy('category');

        return view('pages.skills', compact('settings', 'skills'));
    }
}
