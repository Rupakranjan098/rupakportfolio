@extends('layouts.app')

@section('title', 'Skills — ' . ($settings['site_name'] ?? 'Rupak Ranjan'))

@section('content')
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

<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="mb-10">
        <span class="inline-block px-3.5 py-1 rounded-full bg-[#B8965A]/15 text-[#B8965A] dark:bg-[#9A7B45]/20 dark:text-[#9A7B45] border border-[#B8965A]/30 text-xs font-extrabold uppercase tracking-wider mb-4">My Skills</span>
        <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-left">Tools I Work With</h1>
        <div class="mt-3 h-1 w-14 rounded-full bg-gradient-to-r from-[#B8965A] to-[#9A7B45]"></div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-5 lg:grid-cols-6 gap-4">
        @foreach($skills->flatten() as $skill)
            @php $iconUrl = $skillIcons[$skill->name] ?? null; @endphp
            <div class="group flex flex-col items-center justify-center p-6 rounded-2xl bg-white/80 dark:bg-[#1A1917]/85 backdrop-blur-xl border border-[#1A1A1A]/10 dark:border-white/10 hover:border-[#B8965A] dark:hover:border-[#9A7B45] hover:shadow-[0_0_24px_rgba(184,150,90,0.2)] transition-all">
                @if($iconUrl)
                    <img src="{{ $iconUrl }}" alt="{{ $skill->name }}" loading="lazy"
                         class="w-12 h-12 object-contain group-hover:scale-110 transition-transform {{ $skill->name === 'GitHub' ? 'dark:invert' : '' }}">
                @else
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-[#B8965A]/15 text-[#B8965A] dark:text-[#FFD43B] text-base font-extrabold">
                        {{ strtoupper(substr($skill->name, 0, 2)) }}
                    </span>
                @endif
                <span class="mt-3 text-sm font-bold text-[#1A1A1A]/85 dark:text-white/85">{{ $skill->name }}</span>
            </div>
        @endforeach
    </div>
</section>
@endsection
