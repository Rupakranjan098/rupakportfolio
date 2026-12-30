@extends('admin.layouts.app')
@section('title', 'Categories')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-extrabold">Categories</h1>
    <a href="{{ route('admin.categories.create') }}" class="px-5 py-2.5 rounded-xl bg-[#B8965A] text-[#1A1A1A] text-sm font-extrabold hover:bg-[#9A7B45]">+ New Category</a>
</div>

<div class="rounded-2xl bg-white dark:bg-[#1A1917] border border-[#1A1A1A]/10 dark:border-white/10 shadow-sm overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="border-b border-[#1A1A1A]/10 dark:border-white/10 text-xs uppercase text-[#1A1A1A]/60 dark:text-white/60">
            <tr>
                <th class="p-4">Name</th>
                <th class="p-4">Type</th>
                <th class="p-4">Projects</th>
                <th class="p-4 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#1A1A1A]/10 dark:divide-white/10">
            @foreach($categories as $category)
                <tr>
                    <td class="p-4 font-bold">{{ $category->name }}</td>
                    <td class="p-4 uppercase text-xs font-extrabold">{{ $category->type }}</td>
                    <td class="p-4">{{ $category->projects_count }}</td>
                    <td class="p-4 text-right space-x-3">
                        <a href="{{ route('admin.categories.edit', $category) }}" class="text-[#B8965A] font-bold hover:underline">Edit</a>
                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Delete this category and its projects?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 font-bold hover:underline cursor-pointer">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
