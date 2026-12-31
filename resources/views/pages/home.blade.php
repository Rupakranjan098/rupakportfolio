@extends('layouts.app')

@section('title', ($settings['site_name'] ?? 'Rupak Ranjan') . ' — ' . ($settings['role_title'] ?? 'Full Stack Developer'))

@section('content')
{{-- HERO: Dark-glowing editorial + One developer. Two screens. --}}
<section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-12 lg:min-h-[calc(100vh-2rem)] lg:flex lg:items-center lg:py-12">
    <div class="grid lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-6 text-left">
            <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#B8965A]/10 text-[#B8965A] dark:bg-[#9A7B45]/20 dark:text-[#FFD43B] border border-[#B8965A]/25 text-xs font-extrabold uppercase tracking-wider mb-4">
                {{ $settings['tagline'] ?? 'One developer. Two screens.' }}
            </span>
            <p class="text-2xl sm:text-3xl font-medium text-[#1A1A1A]/80 dark:text-white/85">Hello, I'm</p>

            <h1 class="mt-1 text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-[1.05]">
                <span class="text-[#1A1A1A] dark:text-white">Rupak </span>
                <span class="text-[#B8965A] dark:text-[#9A7B45]">Ranjan</span>
            </h1>

            <p class="mt-3 text-lg sm:text-xl font-semibold text-[#1A1A1A]/80 dark:text-white/85">
                {{ $settings['role_title'] ?? 'Full Stack Developer' }}
                <span class="text-[#B8965A] dark:text-[#9A7B45] font-extrabold">&amp;</span>
                UI/UX Designer
            </p>

            <div class="mt-4 h-1 w-14 rounded-full bg-gradient-to-r from-[#B8965A] to-[#9A7B45]"></div>

            <p class="mt-5 text-base text-[#1A1A1A]/75 dark:text-white/70 max-w-md leading-relaxed">
                {{ $settings['bio'] ?? 'I build modern web and mobile experiences with clean design and powerful code.' }}
            </p>

            {{-- Web / App Screen Toggle --}}
            <div class="mt-7 flex justify-center sm:justify-start">
                <div class="inline-flex items-center p-1 rounded-full bg-white/80 dark:bg-[#1A1917] border border-[#1A1A1A]/15 dark:border-[#B8965A]/40" role="group" aria-label="Switch device preview between Web and App">
                    <button type="button" data-screen-toggle="web" aria-pressed="true"
                        class="px-4 py-2 rounded-full text-xs font-extrabold bg-[#B8965A] text-white shadow-sm transition-colors cursor-pointer">
                        Web Screen
                    </button>
                    <button type="button" data-screen-toggle="app" aria-pressed="false"
                        class="px-4 py-2 rounded-full text-xs font-extrabold text-[#1A1A1A] dark:text-white/80 transition-colors cursor-pointer">
                        App Screen
                    </button>
                </div>
            </div>

            <div class="mt-6 sm:mt-10 flex flex-wrap items-center justify-center sm:justify-start gap-3 sm:gap-4">
                <a href="{{ route('contact.index') }}"
                   class="inline-flex items-center gap-2 px-5 py-3 sm:px-7 sm:py-3.5 rounded-full bg-gradient-to-r from-[#B8965A] to-[#9A7B45] text-white text-xs sm:text-sm font-extrabold shadow-[0_6px_24px_rgba(184,150,90,0.4)] hover:opacity-95 transition-opacity">
                    Let's Work Together <span>&rarr;</span>
                </a>
                <a href="{{ route('projects.index') }}"
                   class="inline-flex items-center gap-2 px-5 py-3 sm:px-6 sm:py-3.5 rounded-full bg-white/80 dark:bg-[#1A1917] border border-[#1A1A1A]/15 dark:border-white/15 text-xs sm:text-sm font-extrabold text-[#1A1A1A] dark:text-white hover:border-[#B8965A] dark:hover:border-[#9A7B45] transition-colors">
                    View Projects <span>&rarr;</span>
                </a>
            </div>
        </div>

        {{-- Morphing Device Frame (MacBook <-> iPhone) --}}
        <div class="lg:col-span-6 flex flex-col items-center">
            <div id="hero-device-frame" class="device-frame mx-auto w-full max-w-3xl rounded-2xl bg-white/90 dark:bg-[#1A1917]/90 backdrop-blur-xl border-[6px] border-[#1A1A1A] dark:border-[#2A2824] shadow-[0_0_50px_rgba(184,150,90,0.22)] overflow-hidden">
                {{-- MacBook Browser Chrome --}}
                <div id="hero-browser-chrome" class="flex items-center justify-between px-4 py-3 bg-[#1A1A1A] dark:bg-[#141311] text-white border-b border-white/10">
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-[#FF5F56]"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-[#FFBD2E]"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-[#27C93F]"></span>
                    </div>
                    <span class="text-xs font-mono text-white/70">rupakranjan.dev/web</span>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-[#B8965A] text-white">MacBook</span>
                </div>

                {{-- iPhone Chrome (Dynamic Island) --}}
                <div id="hero-phone-chrome" class="hidden flex items-center justify-between px-5 py-3.5 bg-[#1A1A1A] dark:bg-[#141311] text-white">
                    <span class="text-xs font-bold">9:41</span>
                    <span class="h-5 w-24 rounded-full bg-black border border-white/15 flex items-center justify-end pr-2">
                        <span class="h-2 w-2 rounded-full bg-[#9A7B45]/70"></span>
                    </span>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-full bg-[#FFD43B] text-[#1A1A1A]">iOS</span>
                </div>

                {{-- Web Projects Panel --}}
                @php $screenWebProjects = $webProjects->isNotEmpty() ? $webProjects : $featuredProjects; @endphp
                <div id="hero-web-panel" class="p-6 bg-[#FAF8F3]/50 dark:bg-[#111110]/60 min-h-[340px] flex flex-col justify-start gap-4">
                    <div class="flex items-center justify-between mb-3 px-1">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-[#1A1A1A]/60 dark:text-white/50">Recent Web Work</span>
                        <span class="text-[11px] font-bold text-[#B8965A] dark:text-[#FFD43B]">{{ $screenWebProjects->count() }} Projects</span>
                    </div>
                    <div class="space-y-3 max-h-[380px] overflow-y-auto pr-1">
                        @foreach($screenWebProjects as $project)
                            <a href="{{ route('projects.show', $project) }}" class="group block p-3.5 rounded-2xl bg-[#FAF8F3]/70 dark:bg-[#111110]/80 border border-[#1A1A1A]/10 dark:border-white/10 hover:border-[#B8965A] dark:hover:border-[#9A7B45] transition-all">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#B8965A]">Web</span>
                                    <span class="text-xs font-bold text-[#B8965A] dark:text-[#FFD43B] group-hover:translate-x-0.5 transition-transform">&rarr;</span>
                                </div>
                                <h3 class="font-bold text-sm mt-1">{{ $project->title }}</h3>
                                <p class="text-xs text-[#1A1A1A]/70 dark:text-white/60 mt-1 line-clamp-2">{{ $project->short_description }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- App Projects Panel --}}
                <div id="hero-app-panel" class="hidden p-5 space-y-3.5 min-h-[480px]">
                    @foreach($appProjects as $project)
                        <a href="{{ route('projects.show', $project) }}" class="group block p-3.5 rounded-2xl bg-[#FAF8F3]/70 dark:bg-[#111110]/80 border border-[#1A1A1A]/10 dark:border-white/10 hover:border-[#B8965A] dark:hover:border-[#9A7B45] transition-all">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#FFD43B]">Mobile App</span>
                                <span class="text-xs font-bold text-[#B8965A] dark:text-[#FFD43B] group-hover:translate-x-0.5 transition-transform">&rarr;</span>
                            </div>
                            <h3 class="font-bold text-sm mt-1">{{ $project->title }}</h3>
                            <p class="text-xs text-[#1A1A1A]/70 dark:text-white/60 mt-1 line-clamp-2">{{ $project->short_description }}</p>
                        </a>
                    @endforeach
                </div>

                {{-- iPhone Home Indicator --}}
                <div id="hero-phone-homebar" class="hidden py-2.5 flex justify-center bg-white/90 dark:bg-[#1A1917]/90">
                    <span class="h-1 w-28 rounded-full bg-[#1A1A1A]/30 dark:bg-white/30"></span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ABOUT & STATS --}}
<section id="about" class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-14">
    <div class="rounded-3xl bg-white/80 dark:bg-[#1A1917]/85 backdrop-blur-xl p-8 sm:p-10 border border-[#1A1A1A]/10 dark:border-[#B8965A]/35 grid lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-7">
            <span class="inline-block text-xs font-extrabold uppercase tracking-widest text-[#B8965A] dark:text-[#9A7B45] mb-2">About Me</span>
            <h2 class="text-3xl font-extrabold tracking-tight text-left">Full Stack Developer for Web &amp; Mobile</h2>
            <p class="mt-3 text-[#1A1A1A]/80 dark:text-white/75 leading-relaxed">
                I'm <strong class="text-[#B8965A] dark:text-[#FFD43B]">{{ $settings['site_name'] ?? 'Rupak Ranjan' }}</strong>, a {{ $settings['role_title'] ?? 'Full Stack Developer' }} focused on building reliable Laravel web applications and intuitive mobile apps.
            </p>
        </div>
        <div class="lg:col-span-5 grid grid-cols-3 gap-3">
            <div class="p-4 rounded-2xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/10 dark:border-white/10">
                <p class="text-3xl font-extrabold text-[#B8965A] dark:text-[#FFD43B]">{{ $settings['experience_years'] ?? '1+' }}</p>
                <p class="text-[11px] text-[#1A1A1A]/70 dark:text-white/60 mt-1 font-bold uppercase">Years Exp.</p>
            </div>
            <div class="p-4 rounded-2xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/10 dark:border-white/10">
                <p class="text-3xl font-extrabold text-[#B8965A] dark:text-[#FFD43B]">{{ $settings['projects_completed'] ?? '5+' }}</p>
                <p class="text-[11px] text-[#1A1A1A]/70 dark:text-white/60 mt-1 font-bold uppercase">Projects</p>
            </div>
            <div class="p-4 rounded-2xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/10 dark:border-white/10">
                <p class="text-3xl font-extrabold text-[#B8965A] dark:text-[#FFD43B]">{{ $settings['happy_clients'] ?? '5+' }}</p>
                <p class="text-[11px] text-[#1A1A1A]/70 dark:text-white/60 mt-1 font-bold uppercase">Clients</p>
            </div>
        </div>
    </div>
</section>

{{-- SERVICES --}}
<section id="services" class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-9">
        <div>
            <span class="inline-block px-3 py-1 rounded-full bg-[#B8965A]/15 text-[#B8965A] dark:bg-[#9A7B45]/20 dark:text-[#9A7B45] border border-[#B8965A]/30 text-xs font-extrabold uppercase tracking-wider mb-3">What I Do</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-left">My Services</h2>
            <div class="mt-2.5 h-1 w-12 rounded-full bg-gradient-to-r from-[#B8965A] to-[#9A7B45]"></div>
        </div>
        <a href="{{ route('services') }}" class="text-sm font-bold text-[#B8965A] dark:text-[#FFD43B] hover:underline">View All Services &rarr;</a>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach($services as $service)
            <article class="group flex flex-col justify-between p-6 rounded-2xl bg-white/80 dark:bg-[#1A1917]/85 backdrop-blur-xl border border-[#1A1A1A]/10 dark:border-white/10 hover:border-[#B8965A] dark:hover:border-[#9A7B45] hover:shadow-[0_0_28px_rgba(184,150,90,0.18)] transition-all">
                <div>
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-[#B8965A]/15 text-[#B8965A] dark:bg-[#9A7B45]/20 dark:text-[#9A7B45] font-extrabold text-sm mb-5">
                        {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <h3 class="text-lg font-extrabold">{{ $service->title }}</h3>
                    <p class="mt-2.5 text-sm text-[#1A1A1A]/75 dark:text-white/70 leading-relaxed">{{ $service->description }}</p>
                </div>
                <a href="{{ route('projects.index') }}" class="mt-5 inline-flex items-center gap-1.5 text-xs font-extrabold text-[#B8965A] dark:text-[#FFD43B] group-hover:translate-x-0.5 transition-transform">
                    View Work <span>&rarr;</span>
                </a>
            </article>
        @endforeach
    </div>
</section>

{{-- FEATURED PROJECTS --}}
<section id="projects" class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-9">
        <div>
            <span class="inline-block px-3 py-1 rounded-full bg-[#B8965A]/15 text-[#B8965A] dark:bg-[#9A7B45]/20 dark:text-[#9A7B45] border border-[#B8965A]/30 text-xs font-extrabold uppercase tracking-wider mb-3">Selected Work</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-left">Featured Projects</h2>
            <div class="mt-2.5 h-1 w-12 rounded-full bg-gradient-to-r from-[#B8965A] to-[#9A7B45]"></div>
        </div>
        <a href="{{ route('projects.index') }}" class="text-sm font-bold text-[#B8965A] dark:text-[#FFD43B] hover:underline">View All Projects &rarr;</a>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        @foreach($featuredProjects as $project)
            <article class="group relative flex flex-col justify-between p-6 rounded-3xl bg-white/85 dark:bg-[#1A1917]/90 backdrop-blur-xl border border-[#1A1A1A]/10 dark:border-[#B8965A]/40 shadow-[0_0_35px_rgba(184,150,90,0.14)] hover:border-[#B8965A] dark:hover:border-[#9A7B45] hover:shadow-[0_0_45px_rgba(184,150,90,0.28)] transition-all overflow-hidden">
                <div>
                    {{-- Top badges --}}
                    <div class="flex items-center justify-between gap-2 mb-5">
                        <span class="inline-flex items-center gap-1.5 text-[11px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full {{ $project->type === 'app' ? 'bg-[#FFD43B] text-[#1A1A1A]' : 'bg-gradient-to-r from-[#B8965A] to-[#9A7B45] text-white' }}">
                            {{ strtoupper($project->type) }}
                        </span>
                        <span class="text-xs font-semibold px-3 py-1 rounded-full bg-[#FAF8F3] dark:bg-white/5 border border-[#1A1A1A]/10 dark:border-white/10 text-[#1A1A1A]/75 dark:text-white/75">
                            {{ $project->category?->name }}
                        </span>
                    </div>

                    {{-- Preview --}}
                    <div class="mb-5 rounded-2xl overflow-hidden aspect-video border border-[#1A1A1A]/10 dark:border-white/10 bg-[#111110]">
                        @if($project->image)
                            <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="h-full p-4 flex flex-col justify-between bg-gradient-to-br from-[#1A1917] via-[#0F1838] to-[#9A7B45]/30 text-white">
                                <div class="flex items-center gap-1.5">
                                    <span class="h-2 w-2 rounded-full bg-[#FFD43B]"></span>
                                    <span class="h-2 w-2 rounded-full bg-white/30"></span>
                                    <span class="h-2 w-2 rounded-full bg-white/20"></span>
                                </div>
                                <div>
                                    <p class="text-[10px] font-mono uppercase tracking-wider text-[#FFD43B]">{{ $project->category?->name }}</p>
                                    <p class="text-lg font-extrabold tracking-tight mt-0.5 line-clamp-1">{{ $project->title }}</p>
                                </div>
                            </div>
                        @endif
                    </div>

                    <h3 class="text-2xl font-extrabold tracking-tight">{{ $project->title }}</h3>
                    <div class="mt-2 h-1 w-10 rounded-full bg-gradient-to-r from-[#B8965A] to-[#9A7B45]"></div>
                    <p class="mt-3 text-sm text-[#1A1A1A]/75 dark:text-white/70 leading-relaxed">{{ $project->short_description }}</p>

                    @if(!empty($project->tech_stack))
                        <div class="mt-4 flex flex-wrap gap-2">
                            @foreach(array_slice($project->tech_stack, 0, 4) as $tech)
                                <span class="px-2.5 py-1 rounded-lg bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/10 dark:border-white/10 text-[11px] font-bold">{{ $tech }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="mt-6 pt-4 border-t border-[#1A1A1A]/10 dark:border-white/10 flex items-center justify-between">
                    <a href="{{ route('projects.show', $project) }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-[#B8965A] to-[#9A7B45] text-white text-xs font-extrabold shadow-[0_4px_20px_rgba(184,150,90,0.4)] hover:opacity-95 transition-opacity">
                        View Project <span>&rarr;</span>
                    </a>
                    <div class="flex items-center gap-2 text-xs font-bold">
                        @if($project->github_url)
                            <a href="{{ $project->github_url }}" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-full border border-[#1A1A1A]/15 dark:border-white/15 hover:border-[#B8965A] dark:hover:border-[#9A7B45]">GitHub</a>
                        @endif
                        @if($project->live_url)
                            <a href="{{ $project->live_url }}" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-full border border-[#1A1A1A]/15 dark:border-white/15 hover:border-[#B8965A] dark:hover:border-[#9A7B45]">Live</a>
                        @endif
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>

{{-- SKILLS --}}
@php
    $skillIcons = [
        'Laravel' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/laravel/laravel-original.svg',
        'PHP' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/php/php-original.svg',
        'MySQL' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/mysql/mysql-original.svg',
        'JavaScript' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/javascript/javascript-original.svg',
        'HTML5' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/html5/html5-original.svg',
        'CSS3' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/css3/css3-original.svg',
        'Tailwind CSS' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/tailwindcss/tailwindcss-original.svg',
        'React' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/react/react-original.svg',
        'Git' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/git/git-original.svg',
        'GitHub' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/github/github-original.svg',
        'React Native' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/react/react-original.svg',
        'Expo' => 'https://cdn.simpleicons.org/expo/ffffff',
    ];
@endphp
<section id="skills" class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <span class="inline-block px-3 py-1 rounded-full bg-[#B8965A]/15 text-[#B8965A] dark:bg-[#9A7B45]/20 dark:text-[#9A7B45] text-xs font-extrabold uppercase tracking-wider mb-3">My Skills</span>
            <h2 class="text-3xl font-extrabold tracking-tight text-left">Tools I Work With</h2>
            <div class="mt-2.5 h-1 w-12 rounded-full bg-gradient-to-r from-[#B8965A] to-[#9A7B45]"></div>
        </div>
        <a href="{{ route('skills') }}" class="text-sm font-bold text-[#B8965A] dark:text-[#FFD43B] hover:underline">All Skills &rarr;</a>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-5 gap-4">
        @foreach($skills as $skill)
            @php $iconUrl = $skillIcons[$skill->name] ?? null; @endphp
            <div class="group flex flex-col items-center justify-center p-5 rounded-2xl bg-white/80 dark:bg-[#1A1917]/85 backdrop-blur-xl border border-[#1A1A1A]/10 dark:border-white/10 hover:border-[#B8965A] dark:hover:border-[#9A7B45] hover:shadow-[0_0_24px_rgba(184,150,90,0.2)] transition-all">
                @if($iconUrl)
                    <img src="{{ $iconUrl }}" alt="{{ $skill->name }}" loading="lazy"
                         class="w-11 h-11 object-contain group-hover:scale-110 transition-transform {{ $skill->name === 'GitHub' ? 'dark:invert' : '' }}">
                @else
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-[#B8965A]/15 text-[#B8965A] dark:text-[#FFD43B] text-sm font-extrabold">
                        {{ strtoupper(substr($skill->name, 0, 2)) }}
                    </span>
                @endif
                <span class="mt-2.5 text-sm font-bold text-[#1A1A1A]/85 dark:text-white/85">{{ $skill->name }}</span>
            </div>
        @endforeach
    </div>
</section>

{{-- PROCESS --}}
<section id="process" class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="mb-12">
        <span class="inline-block px-3 py-1 rounded-full bg-[#B8965A]/15 text-[#B8965A] dark:bg-[#9A7B45]/20 dark:text-[#9A7B45] border border-[#B8965A]/30 text-xs font-extrabold uppercase tracking-wider mb-3">My Process</span>
        <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-left">How I Work</h2>
        <div class="mt-2.5 h-1 w-12 rounded-full bg-gradient-to-r from-[#B8965A] to-[#9A7B45]"></div>
    </div>

    <div class="relative grid sm:grid-cols-2 lg:grid-cols-5 gap-6">
        <div class="hidden lg:block absolute top-11 left-[10%] right-[10%] border-t-2 border-dashed border-[#B8965A]/30 dark:border-[#9A7B45]/30" aria-hidden="true"></div>
        @foreach($processSteps as $step)
            <div class="relative flex flex-col items-center text-center">
                <span class="text-xs font-extrabold text-[#1A1A1A]/50 dark:text-white/45 mb-3">{{ $step['number'] }}</span>
                <div class="relative z-10 h-16 w-16 rounded-full bg-white dark:bg-[#1A1917] border-2 {{ $loop->iteration === 3 ? 'border-[#B8965A] dark:border-[#9A7B45] shadow-[0_0_24px_rgba(184,150,90,0.35)]' : 'border-[#1A1A1A]/15 dark:border-white/15' }} flex items-center justify-center text-base font-extrabold text-[#B8965A] dark:text-[#FFD43B]">
                    {{ $step['number'] }}
                </div>
                <h3 class="text-base font-extrabold mt-4">{{ $step['title'] }}</h3>
                <p class="mt-1.5 text-xs text-[#1A1A1A]/75 dark:text-white/65 leading-relaxed max-w-[190px]">{{ $step['description'] }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- CUSTOMER REVIEWS --}}
<section id="reviews" class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="mb-9">
        <span class="inline-block px-3 py-1 rounded-full bg-[#B8965A]/40 text-[#1A1A1A] dark:bg-[#B8965A]/20 dark:text-[#B8965A] border border-[#B8965A] text-xs font-extrabold uppercase tracking-wider mb-3">Testimonials</span>
        <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-left">Client Reviews</h2>
        <div class="mt-2.5 h-1 w-12 rounded-full bg-[#B8965A]"></div>
    </div>

    <div class="grid md:grid-cols-3 gap-5">
        @foreach($reviews as $review)
            <article class="flex flex-col justify-between p-6 rounded-3xl bg-white/85 dark:bg-[#1A1917]/90 backdrop-blur-xl border border-[#1A1A1A]/10 dark:border-[#B8965A]/30 shadow-[0_0_30px_rgba(169,205,184,0.14)] hover:border-[#B8965A] transition-all">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-0.5 text-[#FFD43B] text-sm" aria-label="{{ $review->rating }} out of 5 stars">
                            @for($i = 0; $i < $review->rating; $i++) &#9733; @endfor
                        </div>
                        <span class="text-2xl font-serif text-[#B8965A] leading-none">&ldquo;</span>
                    </div>
                    <p class="text-sm text-[#1A1A1A]/80 dark:text-white/75 leading-relaxed">{{ $review->quote }}</p>
                </div>
                <div class="mt-6 pt-4 border-t border-[#1A1A1A]/10 dark:border-white/10 flex items-center gap-3">
                    <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#B8965A]/35 text-[#1A1A1A] dark:bg-[#B8965A]/20 dark:text-[#B8965A] text-xs font-extrabold">
                        {{ strtoupper(substr($review->name, 0, 2)) }}
                    </span>
                    <div>
                        <p class="font-extrabold text-sm">{{ $review->name }}</p>
                        <p class="text-xs text-[#1A1A1A]/60 dark:text-white/55">{{ $review->role }}</p>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endsection
