@extends('layouts.app')

@section('title', 'My Work — ' . ($settings['site_name'] ?? 'Rupak Ranjan'))

@section('content')
<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="space-y-6 mb-10">
        <div>
            <span class="inline-block px-3.5 py-1 rounded-full bg-[#B8965A]/15 text-[#B8965A] dark:bg-[#9A7B45]/20 dark:text-[#9A7B45] border border-[#B8965A]/30 text-xs font-extrabold uppercase tracking-wider mb-4">Portfolio</span>
            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-left whitespace-nowrap">My Work</h1>
            <div class="mt-3 h-1 w-14 rounded-full bg-gradient-to-r from-[#B8965A] to-[#9A7B45]"></div>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('projects.index') }}"
               class="px-4 py-2 rounded-full text-xs font-extrabold border transition-all {{ !request('category') && !request('type') ? 'bg-gradient-to-r from-[#B8965A] to-[#9A7B45] text-white border-transparent shadow-[0_4px_16px_rgba(184,150,90,0.35)]' : 'bg-white/80 dark:bg-[#1A1917]/85 border-[#1A1A1A]/15 dark:border-white/15 hover:border-[#B8965A]' }}">
                All
            </a>
            @foreach($categories as $category)
                <a href="{{ route('projects.index', ['category' => $category->slug]) }}"
                   class="px-4 py-2 rounded-full text-xs font-extrabold border transition-all {{ request('category') === $category->slug ? 'bg-gradient-to-r from-[#B8965A] to-[#9A7B45] text-white border-transparent shadow-[0_4px_16px_rgba(184,150,90,0.35)]' : 'bg-white/80 dark:bg-[#1A1917]/85 border-[#1A1A1A]/15 dark:border-white/15 hover:border-[#B8965A]' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>
    </div>

    @php
        $latestList = $projects->where('id', '>', 11)->sortByDesc('created_at');
        $specialSlugs = ['saas', 'ai-automation', 'frontend', 'backend', '3d-web'];
        $sections = [
            'Web' => $projects->where('type', 'web')->reject(fn ($p) => in_array($p->category?->slug, $specialSlugs, true)),
            'App' => $projects->where('type', 'app')->reject(fn ($p) => in_array($p->category?->slug, $specialSlugs, true)),
            'SaaS' => $projects->filter(fn ($p) => $p->category?->slug === 'saas'),
            'AI Automation' => $projects->filter(fn ($p) => $p->category?->slug === 'ai-automation'),
            'Frontend' => $projects->filter(fn ($p) => $p->category?->slug === 'frontend'),
            'Backend' => $projects->filter(fn ($p) => $p->category?->slug === 'backend'),
            '3D Web' => $projects->filter(fn ($p) => $p->category?->slug === '3d-web'),
        ];
    @endphp

    @if($projects->isEmpty())
        <p class="text-[#1A1A1A]/70 dark:text-white/70">No projects found in this category.</p>
    @else
        @if($latestList->isNotEmpty() && !request('category'))
            <div class="mb-12">
                <div class="flex items-center gap-3 mb-6">
                    <h2 class="text-2xl font-extrabold tracking-tight">My Latest Work</h2>
                    <span class="px-2.5 py-0.5 rounded-full bg-[#B8965A] text-[#1A1A1A] text-xs font-extrabold">New</span>
                </div>
                <div class="grid md:grid-cols-2 gap-6">
                    @foreach($latestList as $project)
                        @include('pages.projects._card', ['project' => $project])
                    @endforeach
                </div>
            </div>
        @endif

        @foreach($sections as $sectionTitle => $sectionItems)
            @if($sectionItems->isNotEmpty())
                <div class="mb-12">
                    <div class="flex items-center gap-3 mb-6">
                        <h2 class="text-2xl font-extrabold tracking-tight">{{ $sectionTitle }}</h2>
                        <span class="px-2.5 py-0.5 rounded-full bg-[#B8965A]/15 text-[#B8965A] text-xs font-extrabold">{{ $sectionItems->count() }}</span>
                    </div>
                    <div class="grid md:grid-cols-2 gap-6">
                        @foreach($sectionItems as $project)
                            @include('pages.projects._card', ['project' => $project])
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    @endif
</section>
@endsection
