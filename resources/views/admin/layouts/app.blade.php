<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — Portfolio Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,600;12..96,700;12..96,800&display=swap" rel="stylesheet">
    <script>
        if (localStorage.getItem('theme') === 'light') {
            document.documentElement.classList.remove('dark');
        } else {
            document.documentElement.classList.add('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FAF8F3] text-[#1A1A1A] dark:bg-[#111110] dark:text-[#FAF8F3] antialiased selection:bg-[#B8965A] selection:text-white">
    <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
        <div class="absolute -top-32 -left-24 h-96 w-96 rounded-full bg-[#B8965A]/15 blur-[120px]"></div>
        <div class="absolute bottom-0 right-0 h-[28rem] w-[28rem] rounded-full bg-[#B8965A]/10 blur-[140px]"></div>
    </div>

    <div class="fixed top-5 right-6 z-40">
        <button id="theme-toggle" type="button" aria-label="Toggle dark mode" aria-pressed="true"
            class="px-3.5 py-2 rounded-full bg-white/85 dark:bg-[#1A1917]/90 backdrop-blur-md border border-[#1A1A1A]/15 dark:border-[#B8965A]/30 shadow-sm hover:border-[#B8965A] transition-colors cursor-pointer">
            <svg class="w-4 h-4 hidden dark:block text-[#FFD43B]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
            <svg class="w-4 h-4 block dark:hidden text-[#1A1A1A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
        </button>
    </div>

    <div class="relative min-h-screen flex flex-col lg:flex-row lg:p-5 gap-6">
        <aside class="lg:w-64 shrink-0 rounded-none lg:rounded-3xl border-b lg:border border-[#B8965A]/25 bg-white/90 dark:bg-[#1A1917]/90 backdrop-blur-xl p-5 flex flex-col justify-between shadow-[0_0_35px_rgba(169,205,184,0.1)]">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 font-extrabold text-lg mb-8 px-2">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-[#B8965A] text-[#1A1A1A] text-xs font-extrabold">RR</span>
                    <div>
                        <span class="block leading-none">Admin</span>
                        <span class="text-[11px] font-semibold text-[#B8965A]">Portfolio CMS</span>
                    </div>
                </a>

                <nav class="space-y-1.5 text-sm font-semibold">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-full transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-[#B8965A] text-[#1A1A1A] font-extrabold shadow-[0_4px_16px_rgba(184,150,90,0.3)]' : 'text-[#1A1A1A]/75 dark:text-white/75 hover:bg-[#1A1A1A]/5 dark:hover:bg-white/5' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.projects.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-full transition-all {{ request()->routeIs('admin.projects.*') ? 'bg-[#B8965A] text-[#1A1A1A] font-extrabold shadow-[0_4px_16px_rgba(184,150,90,0.3)]' : 'text-[#1A1A1A]/75 dark:text-white/75 hover:bg-[#1A1A1A]/5 dark:hover:bg-white/5' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                        <span>My Work</span>
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-full transition-all {{ request()->routeIs('admin.categories.*') ? 'bg-[#B8965A] text-[#1A1A1A] font-extrabold shadow-[0_4px_16px_rgba(184,150,90,0.3)]' : 'text-[#1A1A1A]/75 dark:text-white/75 hover:bg-[#1A1A1A]/5 dark:hover:bg-white/5' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        <span>Categories</span>
                    </a>
                    <a href="{{ route('admin.services.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-full transition-all {{ request()->routeIs('admin.services.*') ? 'bg-[#B8965A] text-[#1A1A1A] font-extrabold shadow-[0_4px_16px_rgba(184,150,90,0.3)]' : 'text-[#1A1A1A]/75 dark:text-white/75 hover:bg-[#1A1A1A]/5 dark:hover:bg-white/5' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>Services</span>
                    </a>
                    <a href="{{ route('admin.skills.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-full transition-all {{ request()->routeIs('admin.skills.*') ? 'bg-[#B8965A] text-[#1A1A1A] font-extrabold shadow-[0_4px_16px_rgba(184,150,90,0.3)]' : 'text-[#1A1A1A]/75 dark:text-white/75 hover:bg-[#1A1A1A]/5 dark:hover:bg-white/5' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        <span>Skills</span>
                    </a>
                    <a href="{{ route('admin.reviews.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-full transition-all {{ request()->routeIs('admin.reviews.*') ? 'bg-[#B8965A] text-[#1A1A1A] font-extrabold shadow-[0_4px_16px_rgba(184,150,90,0.3)]' : 'text-[#1A1A1A]/75 dark:text-white/75 hover:bg-[#1A1A1A]/5 dark:hover:bg-white/5' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                        <span>Reviews</span>
                    </a>
                    <a href="{{ route('admin.messages.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-full transition-all {{ request()->routeIs('admin.messages.*') ? 'bg-[#B8965A] text-[#1A1A1A] font-extrabold shadow-[0_4px_16px_rgba(184,150,90,0.3)]' : 'text-[#1A1A1A]/75 dark:text-white/75 hover:bg-[#1A1A1A]/5 dark:hover:bg-white/5' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>Messages</span>
                    </a>
                    <a href="{{ route('admin.visitors.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-full transition-all {{ request()->routeIs('admin.visitors.*') ? 'bg-[#B8965A] text-[#1A1A1A] font-extrabold shadow-[0_4px_16px_rgba(184,150,90,0.3)]' : 'text-[#1A1A1A]/75 dark:text-white/75 hover:bg-[#1A1A1A]/5 dark:hover:bg-white/5' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Visitors</span>
                    </a>
                    <a href="{{ route('admin.settings.edit') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-full transition-all {{ request()->routeIs('admin.settings.*') ? 'bg-[#B8965A] text-[#1A1A1A] font-extrabold shadow-[0_4px_16px_rgba(184,150,90,0.3)]' : 'text-[#1A1A1A]/75 dark:text-white/75 hover:bg-[#1A1A1A]/5 dark:hover:bg-white/5' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Settings &amp; CV</span>
                    </a>
                </nav>
            </div>

            <div class="pt-6 mt-6 border-t border-white/10 space-y-2 text-sm">
                <a href="{{ route('home') }}" target="_blank" class="block px-4 py-2 rounded-full text-[#B8965A] font-bold hover:bg-white/5">View Public Site &rarr;</a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 rounded-full text-red-400 font-bold hover:bg-white/5 cursor-pointer">Logout</button>
                </form>
            </div>
        </aside>

        <main class="flex-1 p-6 lg:p-8 max-w-6xl">
            @if(session('success'))
                <div class="mb-6 p-4 rounded-2xl bg-[#B8965A]/15 border border-[#B8965A]/35 text-[#B8965A] text-sm font-bold">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 rounded-2xl bg-red-500/15 border border-red-500/35 text-red-400 text-sm font-bold">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
