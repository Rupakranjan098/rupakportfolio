@extends('admin.layouts.app')
@section('title', 'Settings & CV')

@section('content')
<div class="mb-8">
    <span class="inline-block px-3 py-1 rounded-full bg-[#B8965A]/15 text-[#B8965A] border border-[#B8965A]/30 text-xs font-extrabold uppercase tracking-wider mb-3">Configuration</span>
    <h1 class="text-3xl font-extrabold">Settings, Profile Photo &amp; CV</h1>
</div>

<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="max-w-3xl space-y-6 p-7 sm:p-8 rounded-3xl bg-white/90 dark:bg-[#1A1917]/90 backdrop-blur-xl border border-[#B8965A]/25 shadow-[0_0_35px_rgba(169,205,184,0.1)]">
    @csrf @method('PUT')

    <div class="grid sm:grid-cols-2 gap-5">
        <div>
            <label class="block text-xs font-extrabold uppercase tracking-wider text-[#1A1A1A]/75 dark:text-[#1A1A1A]/70 dark:text-white/70 mb-2">Site Name</label>
            <input type="text" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? 'Rupak Ranjan') }}" required class="w-full px-4 py-3 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm focus:border-[#B8965A] focus:outline-none">
        </div>
        <div>
            <label class="block text-xs font-extrabold uppercase tracking-wider text-[#1A1A1A]/75 dark:text-[#1A1A1A]/70 dark:text-white/70 mb-2">Role Title</label>
            <input type="text" name="role_title" value="{{ old('role_title', $settings['role_title'] ?? 'Full Stack Developer') }}" required class="w-full px-4 py-3 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm focus:border-[#B8965A] focus:outline-none">
        </div>
    </div>

    <div class="grid sm:grid-cols-2 gap-5">
        <div>
            <label class="block text-xs font-extrabold uppercase tracking-wider text-[#1A1A1A]/75 dark:text-[#1A1A1A]/70 dark:text-white/70 mb-2">Tagline</label>
            <input type="text" name="tagline" value="{{ old('tagline', $settings['tagline'] ?? 'One developer. Two screens.') }}" required class="w-full px-4 py-3 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm focus:border-[#B8965A] focus:outline-none">
        </div>
        <div>
            <label class="block text-xs font-extrabold uppercase tracking-wider text-[#1A1A1A]/75 dark:text-[#1A1A1A]/70 dark:text-white/70 mb-2">Availability</label>
            <input type="text" name="availability" value="{{ old('availability', $settings['availability'] ?? 'Available for freelance') }}" required class="w-full px-4 py-3 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm focus:border-[#B8965A] focus:outline-none">
        </div>
    </div>

    <div>
        <label class="block text-xs font-extrabold uppercase tracking-wider text-[#1A1A1A]/75 dark:text-[#1A1A1A]/70 dark:text-white/70 mb-2">Bio</label>
        <textarea name="bio" rows="3" required class="w-full px-4 py-3 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm focus:border-[#B8965A] focus:outline-none">{{ old('bio', $settings['bio'] ?? '') }}</textarea>
    </div>

    <div class="grid sm:grid-cols-2 gap-5">
        <div>
            <label class="block text-xs font-extrabold uppercase tracking-wider text-[#1A1A1A]/75 dark:text-[#1A1A1A]/70 dark:text-white/70 mb-2">Email</label>
            <input type="email" name="email" value="{{ old('email', $settings['email'] ?? '') }}" required class="w-full px-4 py-3 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm focus:border-[#B8965A] focus:outline-none">
        </div>
        <div>
            <label class="block text-xs font-extrabold uppercase tracking-wider text-[#1A1A1A]/75 dark:text-[#1A1A1A]/70 dark:text-white/70 mb-2">Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $settings['phone'] ?? '') }}" required class="w-full px-4 py-3 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm focus:border-[#B8965A] focus:outline-none">
        </div>
    </div>

    <div class="grid sm:grid-cols-2 gap-5">
        <div>
            <label class="block text-xs font-extrabold uppercase tracking-wider text-[#1A1A1A]/75 dark:text-[#1A1A1A]/70 dark:text-white/70 mb-2">LinkedIn URL</label>
            <input type="url" name="linkedin_url" value="{{ old('linkedin_url', $settings['linkedin_url'] ?? '') }}" class="w-full px-4 py-3 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm focus:border-[#B8965A] focus:outline-none">
        </div>
        <div>
            <label class="block text-xs font-extrabold uppercase tracking-wider text-[#1A1A1A]/75 dark:text-[#1A1A1A]/70 dark:text-white/70 mb-2">GitHub URL</label>
            <input type="url" name="github_url" value="{{ old('github_url', $settings['github_url'] ?? '') }}" class="w-full px-4 py-3 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm focus:border-[#B8965A] focus:outline-none">
        </div>
    </div>

    <div class="grid sm:grid-cols-2 gap-5 pt-4 border-t border-[#1A1A1A]/10 dark:border-white/10">
        <div class="p-4 rounded-2xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/10 dark:border-white/10">
            <label class="block text-xs font-extrabold uppercase tracking-wider text-[#1A1A1A]/75 dark:text-[#1A1A1A]/70 dark:text-white/70 mb-3">Profile Photo</label>
            @if(!empty($settings['profile_photo']))
                <img src="{{ asset('storage/' . $settings['profile_photo']) }}" alt="Profile" class="h-16 w-16 rounded-full object-cover mb-3 ring-2 ring-[#B8965A]">
            @endif
            <input type="file" name="profile_photo" accept="image/*" class="text-xs text-[#1A1A1A]/75 dark:text-white/75 file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#B8965A]/20 file:text-[#B8965A] hover:file:bg-[#B8965A]/30">
        </div>
        <div class="p-4 rounded-2xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/10 dark:border-white/10">
            <label class="block text-xs font-extrabold uppercase tracking-wider text-[#1A1A1A]/75 dark:text-[#1A1A1A]/70 dark:text-white/70 mb-3">CV (PDF)</label>
            @if(!empty($settings['cv_file']))
                <a href="{{ asset('storage/' . $settings['cv_file']) }}" target="_blank" class="inline-block text-xs font-bold text-[#B8965A] underline mb-3">View Current CV &rarr;</a>
            @endif
            <input type="file" name="cv_file" accept="application/pdf" class="text-xs text-[#1A1A1A]/75 dark:text-white/75 file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#B8965A]/20 file:text-[#B8965A] hover:file:bg-[#B8965A]/30">
        </div>
    </div>

    <button type="submit" class="px-8 py-3.5 rounded-full bg-[#B8965A] text-[#1A1A1A] font-extrabold shadow-[0_4px_20px_rgba(169,205,184,0.3)] hover:bg-[#93BFA6] transition-colors cursor-pointer">
        Save Settings
    </button>
</form>
@endsection
