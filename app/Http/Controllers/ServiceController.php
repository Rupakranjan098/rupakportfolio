<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Setting;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $settings = Setting::pluck('value', 'key');
        $services = Service::orderBy('sort_order')->get();

        return view('pages.services', compact('settings', 'services'));
    }
}
