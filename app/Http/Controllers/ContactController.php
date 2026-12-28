<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Message;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        $settings = Setting::pluck('value', 'key');

        return view('pages.contact', compact('settings'));
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        Message::create([
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'subject' => $request->validated('subject'),
            'message' => $request->validated('message'),
        ]);

        return back()->with('success', 'Thanks for reaching out! Your message has been received.');
    }
}
