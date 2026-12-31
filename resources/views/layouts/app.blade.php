<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $siteName = $settings['site_name'] ?? 'Rupak Ranjan';
        $roleTitle = $settings['role_title'] ?? 'Full Stack Developer';
        $metaTitle = trim($__env->yieldContent('title', "$siteName — $roleTitle"));
        $metaDescription = trim($__env->yieldContent('description', $settings['bio'] ?? 'One developer. Two screens. Full Stack Laravel & Mobile App Developer available for freelance.'));
        $profilePhoto = !empty($settings['profile_photo']) ? asset('storage/' . $settings['profile_photo']) : null;
    @endphp

    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ $siteName }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">

    @if(config('services.google.site_verification') ?? env('GOOGLE_SITE_VERIFICATION'))
        <meta name="google-site-verification" content="{{ env('GOOGLE_SITE_VERIFICATION') }}">
    @endif

    @if(env('GA_MEASUREMENT_ID'))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ env('GA_MEASUREMENT_ID') }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ env('GA_MEASUREMENT_ID') }}');
        </script>
    @endif

    <!-- Bricolage Grotesque -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,500;12..96,600;12..96,700;12..96,800&display=swap" rel="stylesheet">

    <script>
        if (localStorage.getItem('theme') === 'light') {
            document.documentElement.classList.remove('dark');
        } else {
            document.documentElement.classList.add('dark');
        }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FAF8F3] text-[#1A1A1A] dark:bg-[#111110] dark:text-[#FAF8F3] antialiased selection:bg-[#B8965A] selection:text-white overflow-x-hidden">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:bg-[#FFD43B] focus:text-[#1A1A1A] focus:font-bold focus:rounded-lg">
        Skip to content
    </a>

    {{-- Skeleton Loading Overlay --}}
    <div id="page-skeleton" class="fixed inset-0 z-50 bg-[#FAF8F3] dark:bg-[#111110] flex items-center justify-center transition-opacity duration-300 pointer-events-none opacity-0" aria-hidden="true">
        <div class="w-full max-w-4xl px-6 space-y-6 animate-pulse">
            <div class="h-6 w-36 rounded-full bg-[#B8965A]/25"></div>
            <div class="h-12 w-3/4 rounded-2xl bg-[#1A1A1A]/10 dark:bg-white/10"></div>
            <div class="grid sm:grid-cols-2 gap-5 pt-4">
                <div class="h-44 rounded-3xl bg-[#1A1A1A]/10 dark:bg-white/10"></div>
                <div class="h-44 rounded-3xl bg-[#1A1A1A]/10 dark:bg-white/10"></div>
            </div>
        </div>
    </div>

    {{-- Ambient background glow (dark mode) --}}
    <div class="pointer-events-none fixed inset-0 overflow-hidden hidden dark:block" aria-hidden="true">
        <div class="absolute -top-32 -left-24 h-96 w-96 rounded-full bg-[#B8965A]/25 blur-[120px]"></div>
        <div class="absolute bottom-0 right-0 h-[28rem] w-[28rem] rounded-full bg-[#9A7B45]/20 blur-[140px]"></div>
    </div>

    {{-- Mobile Top Bar --}}
    <header class="lg:hidden sticky top-3 z-40 mx-3 sm:mx-6 mt-3">
        <div class="px-3.5 h-14 rounded-full border border-[#1A1A1A]/15 dark:border-[#B8965A]/35 bg-[#FAF8F3]/90 dark:bg-[#141311]/90 backdrop-blur-xl shadow-[0_8px_30px_rgba(0,0,0,0.22),0_0_24px_rgba(184,150,90,0.16)] flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 min-w-0">
                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-[#D9B675] to-[#9A7B45] text-[#111110] text-xs font-extrabold shadow-[0_0_14px_rgba(184,150,90,0.35)]">RR</span>
                <span class="font-extrabold text-base tracking-tight truncate">{{ $siteName }}</span>
            </a>
            <div class="flex items-center gap-2 shrink-0">
                <button id="theme-toggle-mobile" type="button" aria-label="Toggle dark mode"
                    class="h-9 w-9 rounded-full border border-[#1A1A1A]/15 dark:border-[#B8965A]/35 bg-white/60 dark:bg-white/5 flex items-center justify-center transition-colors">
                    <span class="dark:hidden">🌙</span>
                    <span class="hidden dark:inline">☀️</span>
                </button>
                <button id="mobile-menu-btn" type="button" aria-label="Toggle navigation menu" aria-expanded="false"
                    class="h-9 w-9 rounded-full border border-[#1A1A1A]/15 dark:border-white/15 bg-white/60 dark:bg-white/5 flex items-center justify-center transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
        <div id="mobile-menu" class="hidden mt-2.5 rounded-3xl border border-[#1A1A1A]/15 dark:border-[#B8965A]/35 p-3 space-y-1 bg-[#FAF8F3]/95 dark:bg-[#141311]/95 backdrop-blur-xl shadow-[0_18px_45px_rgba(0,0,0,0.45),0_0_24px_rgba(184,150,90,0.14)]">
            <a href="{{ route('home') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-2xl text-sm transition-all {{ request()->routeIs('home') ? 'bg-gradient-to-r from-[#D9B675] to-[#B8965A] text-[#111110] font-bold shadow-[0_4px_16px_rgba(184,150,90,0.35)]' : 'font-semibold text-[#1A1A1A]/80 dark:text-white/80 hover:bg-[#1A1A1A]/5 dark:hover:bg-white/5' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Home</span>
            </a>
            <a href="{{ route('home') }}#about" class="flex items-center gap-3 px-4 py-2.5 rounded-2xl text-sm font-semibold text-[#1A1A1A]/80 dark:text-white/80 hover:bg-[#1A1A1A]/5 dark:hover:bg-white/5 transition-all">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <span>About</span>
            </a>
            <a href="{{ route('projects.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-2xl text-sm transition-all {{ request()->routeIs('projects.*') ? 'bg-gradient-to-r from-[#D9B675] to-[#B8965A] text-[#111110] font-bold shadow-[0_4px_16px_rgba(184,150,90,0.35)]' : 'font-semibold text-[#1A1A1A]/80 dark:text-white/80 hover:bg-[#1A1A1A]/5 dark:hover:bg-white/5' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                <span>My Work</span>
            </a>
            <a href="{{ route('services') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-2xl text-sm transition-all {{ request()->routeIs('services') ? 'bg-gradient-to-r from-[#D9B675] to-[#B8965A] text-[#111110] font-bold shadow-[0_4px_16px_rgba(184,150,90,0.35)]' : 'font-semibold text-[#1A1A1A]/80 dark:text-white/80 hover:bg-[#1A1A1A]/5 dark:hover:bg-white/5' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <span>Services</span>
            </a>
            <a href="{{ route('skills') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-2xl text-sm transition-all {{ request()->routeIs('skills') ? 'bg-gradient-to-r from-[#D9B675] to-[#B8965A] text-[#111110] font-bold shadow-[0_4px_16px_rgba(184,150,90,0.35)]' : 'font-semibold text-[#1A1A1A]/80 dark:text-white/80 hover:bg-[#1A1A1A]/5 dark:hover:bg-white/5' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                <span>Skills</span>
            </a>
            <a href="{{ route('contact.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-2xl text-sm transition-all {{ request()->routeIs('contact.*') ? 'bg-gradient-to-r from-[#D9B675] to-[#B8965A] text-[#111110] font-bold shadow-[0_4px_16px_rgba(184,150,90,0.35)]' : 'font-semibold text-[#1A1A1A]/80 dark:text-white/80 hover:bg-[#1A1A1A]/5 dark:hover:bg-white/5' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <span>Contact</span>
            </a>
        </div>
    </header>

    {{-- Desktop Floating Left Glassmorphic Sidebar --}}
    <aside class="hidden lg:flex fixed left-6 top-6 bottom-6 w-60 z-40 flex-col justify-between p-5 rounded-3xl bg-white/80 dark:bg-[#1A1917]/85 backdrop-blur-xl border border-[#1A1A1A]/10 dark:border-[#B8965A]/40 shadow-[0_0_40px_rgba(184,150,90,0.18)]">
        <div>
            {{-- Avatar (with admin image picker) --}}
            <div class="flex flex-col items-center pt-2 pb-6">
                <div class="relative group h-24 w-24 rounded-full p-1 bg-gradient-to-tr from-[#B8965A] to-[#9A7B45] shadow-[0_0_25px_rgba(184,150,90,0.45)]">
                    @if($profilePhoto)
                        <img src="{{ $profilePhoto }}" alt="{{ $siteName }}" class="h-full w-full rounded-full object-cover">
                    @else
                        <div class="h-full w-full rounded-full bg-[#1A1A1A] flex items-center justify-center text-2xl font-extrabold text-[#FFD43B]">
                            RR
                        </div>
                    @endif

                    @auth
                        <form action="{{ route('admin.profile-photo.update') }}" method="POST" enctype="multipart/form-data" class="absolute inset-0">
                            @csrf
                            <label for="sidebar-photo-picker" title="Change profile photo"
                                class="absolute inset-0 rounded-full bg-black/55 opacity-0 group-hover:opacity-100 flex items-center justify-center cursor-pointer transition-opacity">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </label>
                            <input id="sidebar-photo-picker" type="file" name="profile_photo" accept="image/*" class="hidden" onchange="this.form.submit()">
                        </form>
                    @endauth
                </div>
                <p class="mt-3 font-extrabold text-sm tracking-tight">{{ $siteName }}</p>
                <span class="mt-1 inline-flex items-center gap-1.5 text-[11px] font-bold text-emerald-600 dark:text-emerald-400">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    Available for work
                </span>
            </div>

            {{-- Nav Links --}}
            <nav aria-label="Primary" class="space-y-1.5 text-sm font-semibold">
                <a href="{{ route('home') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-full transition-all {{ request()->routeIs('home') ? 'bg-gradient-to-r from-[#B8965A] to-[#9A7B45] text-white shadow-[0_4px_20px_rgba(184,150,90,0.45)]' : 'text-[#1A1A1A]/75 dark:text-white/75 hover:bg-[#B8965A]/10 dark:hover:bg-white/5' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Home</span>
                </a>
                <a href="{{ route('home') }}#about"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-full text-[#1A1A1A]/75 dark:text-white/75 hover:bg-[#B8965A]/10 dark:hover:bg-white/5 transition-all">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span>About</span>
                </a>
                <a href="{{ route('projects.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-full transition-all {{ request()->routeIs('projects.*') ? 'bg-gradient-to-r from-[#B8965A] to-[#9A7B45] text-white shadow-[0_4px_20px_rgba(184,150,90,0.45)]' : 'text-[#1A1A1A]/75 dark:text-white/75 hover:bg-[#B8965A]/10 dark:hover:bg-white/5' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                    <span>My Work</span>
                </a>
                <a href="{{ route('services') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-full transition-all {{ request()->routeIs('services') ? 'bg-gradient-to-r from-[#B8965A] to-[#9A7B45] text-white shadow-[0_4px_20px_rgba(184,150,90,0.45)]' : 'text-[#1A1A1A]/75 dark:text-white/75 hover:bg-[#B8965A]/10 dark:hover:bg-white/5' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span>Services</span>
                </a>
                <a href="{{ route('skills') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-full transition-all {{ request()->routeIs('skills') ? 'bg-gradient-to-r from-[#B8965A] to-[#9A7B45] text-white shadow-[0_4px_20px_rgba(184,150,90,0.45)]' : 'text-[#1A1A1A]/75 dark:text-white/75 hover:bg-[#B8965A]/10 dark:hover:bg-white/5' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    <span>Skills</span>
                </a>
                <a href="{{ route('contact.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-full transition-all {{ request()->routeIs('contact.*') ? 'bg-gradient-to-r from-[#B8965A] to-[#9A7B45] text-white shadow-[0_4px_20px_rgba(184,150,90,0.45)]' : 'text-[#1A1A1A]/75 dark:text-white/75 hover:bg-[#B8965A]/10 dark:hover:bg-white/5' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span>Contact</span>
                </a>
            </nav>
        </div>

        {{-- Download CV + Follow Me --}}
        <div class="pt-4 border-t border-[#1A1A1A]/10 dark:border-white/10 space-y-4">
            @php
                $hasCv = !empty($settings['cv_file']);
                $cvUrl = $hasCv ? asset('storage/' . $settings['cv_file']) : (auth()->check() ? route('admin.settings.edit') : route('contact.index'));
            @endphp
            <a href="{{ $cvUrl }}" @if($hasCv) download="Rupak_Ranjan_CV.pdf" target="_blank" @endif
               class="flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-full bg-[#B8965A]/10 dark:bg-[#9A7B45]/15 text-[#B8965A] dark:text-[#FFD43B] border border-[#B8965A]/25 dark:border-[#9A7B45]/35 text-xs font-extrabold hover:bg-[#B8965A] hover:text-white dark:hover:bg-[#9A7B45] dark:hover:text-white transition-all">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>Download CV</span>
            </a>

            <div>
                <p class="text-xs font-semibold text-[#1A1A1A]/60 dark:text-white/50 mb-3">Follow Me</p>
            <div class="flex items-center gap-2.5">
                <a href="{{ $settings['github_url'] ?? 'https://github.com/Rupakranjan098' }}" target="_blank" rel="noopener noreferrer" aria-label="GitHub"
                   class="h-9 w-9 rounded-full border border-[#1A1A1A]/15 dark:border-white/15 flex items-center justify-center text-[#1A1A1A]/80 dark:text-white/80 hover:bg-[#B8965A] hover:text-white hover:border-[#B8965A] dark:hover:bg-[#9A7B45] dark:hover:border-[#9A7B45] transition-all">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd"/></svg>
                </a>
                <a href="{{ $settings['linkedin_url'] ?? 'https://www.linkedin.com/in/itsrupak/' }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"
                   class="h-9 w-9 rounded-full border border-[#1A1A1A]/15 dark:border-white/15 flex items-center justify-center text-[#1A1A1A]/80 dark:text-white/80 hover:bg-[#B8965A] hover:text-white hover:border-[#B8965A] dark:hover:bg-[#9A7B45] dark:hover:border-[#9A7B45] transition-all">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
                </a>
                <a href="mailto:{{ $settings['email'] ?? 'rupakranjanmohanta13@gmail.com' }}" aria-label="Email"
                   class="h-9 w-9 rounded-full border border-[#1A1A1A]/15 dark:border-white/15 flex items-center justify-center text-[#1A1A1A]/80 dark:text-white/80 hover:bg-[#B8965A] hover:text-white hover:border-[#B8965A] dark:hover:bg-[#9A7B45] dark:hover:border-[#9A7B45] transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </a>
            </div>
            </div>
        </div>
    </aside>

    {{-- Top-right Theme Toggle (Desktop) --}}
    <div class="hidden lg:block fixed top-6 right-8 z-40">
        <button id="theme-toggle" type="button" aria-label="Toggle dark mode" aria-pressed="true"
            class="px-4 py-2 rounded-full bg-white/80 dark:bg-[#1A1917]/85 backdrop-blur-md border border-[#1A1A1A]/15 dark:border-white/15 shadow-sm hover:border-[#B8965A] dark:hover:border-[#9A7B45] transition-colors cursor-pointer">
            <svg class="w-4 h-4 hidden dark:block text-[#FFD43B]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
            </svg>
            <svg class="w-4 h-4 block dark:hidden text-[#1A1A1A]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
        </button>
    </div>

    {{-- Main Content shifted right on desktop to clear floating sidebar --}}
    <div class="lg:pl-72">
        <main id="main-content" class="min-h-screen">
            @yield('content')
        </main>

        <footer class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pb-10 mt-16">
            <div class="p-6 sm:p-8 rounded-3xl bg-white/80 dark:bg-[#1A1917]/85 backdrop-blur-xl border border-[#1A1A1A]/10 dark:border-[#B8965A]/35 shadow-[0_0_35px_rgba(184,150,90,0.12)] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
                <div>
                    <p class="font-extrabold text-lg">{{ $siteName }}</p>
                    <p class="text-xs text-[#1A1A1A]/65 dark:text-white/60 mt-1">{{ $settings['tagline'] ?? 'One developer. Two screens.' }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-2.5 text-xs font-bold">
                    <a href="mailto:{{ $settings['email'] ?? 'rupakranjanmohanta13@gmail.com' }}" class="px-4 py-2 rounded-full border border-[#1A1A1A]/15 dark:border-white/15 hover:border-[#B8965A] dark:hover:border-[#9A7B45] transition-colors">Email</a>
                    <a href="{{ $settings['linkedin_url'] ?? 'https://www.linkedin.com/in/itsrupak/' }}" target="_blank" rel="noopener noreferrer" class="px-4 py-2 rounded-full border border-[#1A1A1A]/15 dark:border-white/15 hover:border-[#B8965A] dark:hover:border-[#9A7B45] transition-colors">LinkedIn</a>
                    <a href="{{ $settings['github_url'] ?? 'https://github.com/Rupakranjan098' }}" target="_blank" rel="noopener noreferrer" class="px-4 py-2 rounded-full border border-[#1A1A1A]/15 dark:border-white/15 hover:border-[#B8965A] dark:hover:border-[#9A7B45] transition-colors">GitHub</a>
                    <a href="{{ route('sitemap') }}" class="px-4 py-2 rounded-full border border-[#1A1A1A]/15 dark:border-white/15 hover:border-[#B8965A] dark:hover:border-[#9A7B45] transition-colors">Sitemap</a>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
