<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use Illuminate\View\View;

class VisitorController extends Controller
{
    public function index(): View
    {
        $visitors = Visitor::latest()->paginate(20);
        $totalUnique = Visitor::distinct('ip_address')->count('ip_address');

        return view('admin.visitors.index', compact('visitors', 'totalUnique'));
    }
}
