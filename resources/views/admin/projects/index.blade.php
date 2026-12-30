@extends('admin.layouts.app')
@section('title', 'My Work')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-extrabold">My Work</h1>
</div>

@php
    $latestProjects = $projects->sortByDesc('created_at')->take(2);
    $webProjects = $projects->where('type', 'web');
    $appProjects = $projects->where('type', 'app');
    $saasProjects = $projects->filter(fn ($p) => $p->category?->slug === 'saas');
    $aiProjects = $projects->filter(fn ($p) => $p->category?->slug === 'ai-automation');
    $frontendProjects = $projects->filter(fn ($p) => $p->category?->slug === 'frontend');
    $backendProjects = $projects->filter(fn ($p) => $p->category?->slug === 'backend');

    $sections = [
        'Latest Work' => $latestProjects,
        'Web' => $webProjects,
        'App' => $appProjects,
        'SaaS' => $saasProjects,
        'AI Automation' => $aiProjects,
        'Frontend' => $frontendProjects,
        'Backend' => $backendProjects,
        '3D Web' => $projects->filter(fn ($p) => $p->category?->slug === '3d-web'),
        'Software/Application' => $projects->filter(fn ($p) => $p->category?->slug === 'software-application'),
    ];
@endphp

<div class="grid sm:grid-cols-4 gap-4 mb-8">
    <div class="p-5 rounded-2xl bg-white dark:bg-[#1A1917] border border-[#1A1A1A]/10 dark:border-white/10 shadow-sm">
        <p class="text-xs font-extrabold uppercase text-[#1A1A1A]/60 dark:text-white/60">Latest Work</p>
        <p class="text-3xl font-extrabold text-[#B8965A] mt-1">{{ $latestProjects->count() }}</p>
    </div>
    <div class="p-5 rounded-2xl bg-white dark:bg-[#1A1917] border border-[#1A1A1A]/10 dark:border-white/10 shadow-sm">
        <p class="text-xs font-extrabold uppercase text-[#1A1A1A]/60 dark:text-white/60">Web</p>
        <p class="text-3xl font-extrabold text-[#B8965A] mt-1">{{ $webProjects->count() }}</p>
    </div>
    <div class="p-5 rounded-2xl bg-white dark:bg-[#1A1917] border border-[#1A1A1A]/10 dark:border-white/10 shadow-sm">
        <p class="text-xs font-extrabold uppercase text-[#1A1A1A]/60 dark:text-white/60">App</p>
        <p class="text-3xl font-extrabold text-[#B8965A] mt-1">{{ $appProjects->count() }}</p>
    </div>
    <div class="p-5 rounded-2xl bg-white dark:bg-[#1A1917] border border-[#1A1A1A]/10 dark:border-white/10 shadow-sm">
        <p class="text-xs font-extrabold uppercase text-[#1A1A1A]/60 dark:text-white/60">SaaS</p>
        <p class="text-3xl font-extrabold text-[#B8965A] mt-1">{{ $saasProjects->count() }}</p>
    </div>
</div>

@php
    $sectionParams = [
        'Latest Work' => ['type' => 'web'],
        'Web' => ['type' => 'web'],
        'App' => ['type' => 'app', 'category' => 'app'],
        'SaaS' => ['type' => 'web', 'category' => 'saas'],
        'AI Automation' => ['type' => 'web', 'category' => 'ai-automation'],
        'Frontend' => ['type' => 'web', 'category' => 'frontend'],
        'Backend' => ['type' => 'web', 'category' => 'backend'],
        '3D Web' => ['type' => 'web', 'category' => '3d-web'],
        'Software/Application' => ['type' => 'web', 'category' => 'software-application'],
    ];
@endphp

@foreach($sectionParams as $groupLabel => $params)
    @php $groupItems = $sections[$groupLabel] ?? collect(); @endphp
    <div class="mb-8">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-lg font-extrabold">{{ $groupLabel }} <span class="text-xs font-bold text-[#B8965A] ml-1">({{ $groupItems->count() }})</span></h2>
            <a href="{{ route('admin.projects.create', $params) }}" class="px-3.5 py-1.5 rounded-full bg-[#B8965A]/15 text-[#B8965A] border border-[#B8965A]/35 text-xs font-extrabold hover:bg-[#B8965A] hover:text-[#1A1A1A] transition-colors">
                + Add {{ $groupLabel }}
            </a>
        </div>
        <div class="rounded-2xl bg-white dark:bg-[#1A1917] border border-[#1A1A1A]/10 dark:border-white/10 shadow-sm overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-[#1A1A1A]/10 dark:border-white/10 text-xs uppercase text-[#1A1A1A]/60 dark:text-white/60">
                    <tr>
                        <th class="p-4">Title</th>
                        <th class="p-4">Category</th>
                        <th class="p-4">Featured</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1A1A1A]/10 dark:divide-white/10">
                    @forelse($groupItems as $project)
                        <tr>
                            <td class="p-4 font-bold">{{ $project->title }}</td>
                            <td class="p-4 text-[#1A1A1A]/70 dark:text-white/70">{{ $project->category?->name }}</td>
                            <td class="p-4">{{ $project->is_featured ? 'Yes' : 'No' }}</td>
                            <td class="p-4 text-right space-x-3">
                                <a href="{{ route('admin.projects.edit', $project) }}" class="text-[#B8965A] font-bold hover:underline">Edit</a>
                                <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="inline" onsubmit="return confirm('Delete this item?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-500 font-bold hover:underline cursor-pointer">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="p-4 text-center text-xs text-[#1A1A1A]/50 dark:text-white/50">No items in {{ $groupLabel }} yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endforeach
<div class="mt-4">{{ $projects->links() }}</div>
@endsection
