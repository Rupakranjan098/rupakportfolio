@extends('layouts.app')

@section('title', 'Services — ' . ($settings['site_name'] ?? 'Rupak Ranjan'))

@section('content')
<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="max-w-2xl mb-12">
        <span class="inline-block px-3.5 py-1 rounded-full bg-[#B8965A]/15 text-[#B8965A] dark:bg-[#9A7B45]/20 dark:text-[#9A7B45] border border-[#B8965A]/30 text-xs font-extrabold uppercase tracking-wider mb-4">Services</span>
        <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-left">What I Build</h1>
        <div class="mt-3 h-1 w-14 rounded-full bg-gradient-to-r from-[#B8965A] to-[#9A7B45]"></div>
        <p class="mt-4 text-lg text-[#1A1A1A]/80 dark:text-white/75">
            From initial UX/UI wireframes to production Laravel applications and mobile apps.
        </p>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($services as $service)
            <article class="group flex flex-col justify-between p-7 rounded-3xl bg-white/85 dark:bg-[#1A1917]/90 backdrop-blur-xl border border-[#1A1A1A]/10 dark:border-[#B8965A]/35 shadow-[0_0_30px_rgba(184,150,90,0.12)] hover:border-[#B8965A] dark:hover:border-[#9A7B45] hover:shadow-[0_0_40px_rgba(184,150,90,0.24)] transition-all">
                <div>
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-[#B8965A]/15 text-[#B8965A] dark:bg-[#9A7B45]/20 dark:text-[#9A7B45] mb-5">
                        @switch($service->icon)
                            @case('palette')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                                @break
                            @case('code')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                                @break
                            @case('layout')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/></svg>
                                @break
                            @case('smartphone')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                @break
                            @case('sparkles')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                                @break
                            @default
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        @endswitch
                    </span>
                    <h2 class="text-xl font-extrabold">{{ $service->title }}</h2>
                    <p class="mt-2.5 text-sm text-[#1A1A1A]/75 dark:text-white/70 leading-relaxed">{{ $service->description }}</p>
                </div>
                <a href="{{ route('projects.index') }}" class="mt-6 inline-flex items-center gap-1.5 text-xs font-extrabold text-[#B8965A] dark:text-[#FFD43B] group-hover:translate-x-0.5 transition-transform">
                    View Work <span>&rarr;</span>
                </a>
            </article>
        @endforeach
    </div>
</section>
@endsection
