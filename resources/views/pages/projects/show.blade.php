@extends('layouts.app')

@section('title', $project->title . ' — ' . ($settings['site_name'] ?? 'Rupak Ranjan'))
@section('description', $project->short_description)

@section('content')
<article class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-[#B8965A] dark:text-[#FFD43B] hover:underline mb-8">
        &larr; Back to My Work
    </a>

    <div class="p-7 sm:p-10 rounded-3xl bg-white/85 dark:bg-[#1A1917]/90 backdrop-blur-xl border border-[#1A1A1A]/10 dark:border-[#B8965A]/40 shadow-[0_0_45px_rgba(184,150,90,0.16)]">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <span class="text-xs font-extrabold uppercase tracking-wider px-3.5 py-1 rounded-full {{ $project->type === 'app' ? 'bg-[#FFD43B] text-[#1A1A1A]' : 'bg-gradient-to-r from-[#B8965A] to-[#9A7B45] text-white' }}">
                {{ strtoupper($project->type) }}
            </span>
            <span class="text-xs font-semibold px-3.5 py-1 rounded-full bg-[#FAF8F3] dark:bg-white/5 border border-[#1A1A1A]/10 dark:border-white/10 text-[#1A1A1A]/75 dark:text-white/75">
                {{ $project->category?->name }}
            </span>
        </div>

        <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-left">{{ $project->title }}</h1>
        <div class="mt-3 h-1 w-14 rounded-full bg-gradient-to-r from-[#B8965A] to-[#9A7B45]"></div>
        <p class="mt-4 text-lg text-[#1A1A1A]/80 dark:text-white/75 leading-relaxed">{{ $project->short_description }}</p>

        <div class="mt-8 rounded-2xl overflow-hidden border border-[#1A1A1A]/10 dark:border-white/10 bg-[#111110]">
            @if($project->image)
                <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" loading="lazy" class="w-full max-h-[460px] object-cover">
            @else
                <div class="h-64 sm:h-72 p-6 sm:p-8 flex flex-col justify-between bg-gradient-to-br from-[#1A1917] via-[#0F1838] to-[#9A7B45]/30 text-white">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="h-3 w-3 rounded-full bg-[#FF5F56]"></span>
                            <span class="h-3 w-3 rounded-full bg-[#FFBD2E]"></span>
                            <span class="h-3 w-3 rounded-full bg-[#27C93F]"></span>
                        </div>
                        <span class="text-xs font-mono text-white/60">{{ strtoupper($project->type) }} PREVIEW</span>
                    </div>
                    <div>
                        <p class="text-xs font-mono uppercase tracking-wider text-[#FFD43B]">{{ $project->category?->name }}</p>
                        <p class="text-2xl sm:text-3xl font-extrabold tracking-tight mt-1">{{ $project->title }}</p>
                    </div>
                </div>
            @endif
        </div>

        <div class="mt-8 pt-8 border-t border-[#1A1A1A]/10 dark:border-white/10">
            <h2 class="text-xl font-extrabold mb-3">Overview</h2>
            <p class="text-[#1A1A1A]/80 dark:text-white/75 leading-relaxed whitespace-pre-line">{{ $project->description }}</p>

            @if(!empty($project->tech_stack))
                <div class="mt-7">
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#B8965A] dark:text-[#9A7B45] mb-3">Tech Stack</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($project->tech_stack as $tech)
                            <span class="px-3.5 py-1.5 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/10 dark:border-white/10 text-xs font-bold">{{ $tech }}</span>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="mt-8 pt-6 border-t border-[#1A1A1A]/10 dark:border-white/10 flex flex-wrap gap-4">
                @if($project->live_url)
                    <a href="{{ $project->live_url }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-gradient-to-r from-[#B8965A] to-[#9A7B45] text-white text-sm font-extrabold shadow-[0_4px_20px_rgba(184,150,90,0.4)] hover:opacity-95 transition-opacity">
                        View Live &rarr;
                    </a>
                @endif
                @if($project->github_url)
                    <a href="{{ $project->github_url }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#FFD43B] text-[#1A1A1A] text-sm font-extrabold hover:opacity-95 transition-opacity">
                        Source on GitHub &rarr;
                    </a>
                @endif
            </div>
        </div>
    </div>

    @if($relatedProjects->isNotEmpty())
        <section class="mt-14">
            <h2 class="text-2xl font-extrabold mb-6">More {{ strtoupper($project->type) }} Projects</h2>
            <div class="grid sm:grid-cols-3 gap-5">
                @foreach($relatedProjects as $related)
                    <a href="{{ route('projects.show', $related) }}" class="block p-5 rounded-2xl bg-white/80 dark:bg-[#1A1917]/85 backdrop-blur-xl border border-[#1A1A1A]/10 dark:border-white/10 hover:border-[#B8965A] dark:hover:border-[#9A7B45] transition-all">
                        <h3 class="font-extrabold">{{ $related->title }}</h3>
                        <p class="mt-1.5 text-xs text-[#1A1A1A]/70 dark:text-white/65 line-clamp-2">{{ $related->short_description }}</p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</article>
@endsection
