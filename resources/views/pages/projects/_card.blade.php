<article class="group relative flex flex-col justify-between p-6 rounded-3xl bg-white/85 dark:bg-[#1A1917]/90 backdrop-blur-xl border border-[#1A1A1A]/10 dark:border-[#B8965A]/40 shadow-[0_0_35px_rgba(184,150,90,0.14)] hover:border-[#B8965A] dark:hover:border-[#9A7B45] hover:shadow-[0_0_45px_rgba(184,150,90,0.28)] transition-all overflow-hidden">
    <div>
        <div class="flex items-center justify-between gap-2 mb-5">
            <span class="inline-flex items-center text-[11px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full {{ $project->type === 'app' ? 'bg-[#FFD43B] text-[#1A1A1A]' : 'bg-gradient-to-r from-[#B8965A] to-[#9A7B45] text-white' }}">
                {{ strtoupper($project->type) }}
            </span>
            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-[#FAF8F3] dark:bg-white/5 border border-[#1A1A1A]/10 dark:border-white/10 text-[#1A1A1A]/75 dark:text-white/75">
                {{ $project->category?->name }}
            </span>
        </div>

        <div class="mb-5 rounded-2xl overflow-hidden aspect-video border border-[#1A1A1A]/10 dark:border-white/10 bg-[#111110]">
            @if($project->image)
                <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
            @else
                <div class="h-full p-4 flex flex-col justify-between bg-gradient-to-br from-[#1A1917] via-[#24211C] to-[#9A7B45]/30 text-white">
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

    <div class="mt-6 pt-4 border-t border-[#1A1A1A]/10 dark:border-white/10 flex items-center justify-between gap-3">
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
