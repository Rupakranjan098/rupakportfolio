<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        $settings = Setting::pluck('value', 'key');

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:100'],
            'role_title' => ['required', 'string', 'max:100'],
            'tagline' => ['required', 'string', 'max:150'],
            'availability' => ['required', 'string', 'max:100'],
            'bio' => ['required', 'string', 'max:1000'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'cv_file' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
        ]);

        foreach (['site_name', 'role_title', 'tagline', 'availability', 'bio', 'email', 'phone', 'linkedin_url', 'github_url'] as $key) {
            Setting::setValue($key, $validated[$key] ?? '');
        }

        if ($request->hasFile('profile_photo')) {
            $old = Setting::getValue('profile_photo');
            if ($old) {
                Storage::disk('public')->delete($old);
            }
            $path = $request->file('profile_photo')->store('profile', 'public');
            Setting::setValue('profile_photo', $path);
        }

        if ($request->hasFile('cv_file')) {
            $old = Setting::getValue('cv_file');
            if ($old) {
                Storage::disk('public')->delete($old);
            }
            $path = $request->file('cv_file')->store('cv', 'public');
            Setting::setValue('cv_file', $path);
        }

        return back()->with('success', 'Settings updated.');
    }

    public function updatePhoto(Request $request): RedirectResponse
    {
        $request->validate([
            'profile_photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $old = Setting::getValue('profile_photo');
        if ($old) {
            Storage::disk('public')->delete($old);
        }

        $path = $request->file('profile_photo')->store('profile', 'public');
        Setting::setValue('profile_photo', $path);

        return back()->with('success', 'Profile photo updated.');
    }
}
