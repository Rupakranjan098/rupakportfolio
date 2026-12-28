@extends('admin.layouts.app')
@section('title', 'Edit Project')

@section('content')
<h1 class="text-3xl font-extrabold mb-6">Edit Project</h1>

<form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data" class="max-w-2xl space-y-5 p-6 rounded-2xl bg-white dark:bg-[#1A1917] border border-[#1A1A1A]/10 dark:border-white/10 shadow-sm">
    @csrf @method('PUT')
    <div>
        <label class="block text-sm font-bold mb-1.5">Title</label>
        <input type="text" name="title" value="{{ old('title', $project->title) }}" required class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm">
    </div>
    <div class="grid sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-bold mb-1.5">Category</label>
            <select name="category_id" required class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $project->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-bold mb-1.5">Screen Type</label>
            <select name="type" required class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm">
                <option value="web" @selected(old('type', $project->type) === 'web')>Web</option>
                <option value="app" @selected(old('type', $project->type) === 'app')>App</option>
            </select>
        </div>
    </div>
    <div>
        <label class="block text-sm font-bold mb-1.5">Short Description</label>
        <input type="text" name="short_description" value="{{ old('short_description', $project->short_description) }}" required class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm">
    </div>
    <div>
        <label class="block text-sm font-bold mb-1.5">Full Description</label>
        <textarea name="description" rows="4" required class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm">{{ old('description', $project->description) }}</textarea>
    </div>
    <div>
        <label class="block text-sm font-bold mb-1.5">Tech Stack (comma separated)</label>
        <input type="text" name="tech_stack" value="{{ old('tech_stack', implode(', ', $project->tech_stack ?? [])) }}" class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm">
    </div>
    <div class="grid sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-bold mb-1.5">Live URL</label>
            <input type="url" name="live_url" value="{{ old('live_url', $project->live_url) }}" class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm">
        </div>
        <div>
            <label class="block text-sm font-bold mb-1.5">GitHub URL</label>
            <input type="url" name="github_url" value="{{ old('github_url', $project->github_url) }}" class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm">
        </div>
    </div>
    <div>
        <label class="block text-sm font-bold mb-1.5">Project Image</label>
        @if($project->image)
            <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="h-24 rounded-lg mb-2 object-cover">
        @endif
        <input type="file" name="image" accept="image/*" class="text-sm">
    </div>
    <label class="flex items-center gap-2 text-sm font-bold">
        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured))>
        <span>Featured on Home</span>
    </label>
    <button type="submit" class="px-6 py-3 rounded-xl bg-[#B8965A] text-white font-extrabold hover:bg-[#2519B8] cursor-pointer">Update Project</button>
</form>
@endsection
