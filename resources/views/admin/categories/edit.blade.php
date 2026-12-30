@extends('admin.layouts.app')
@section('title', 'Edit Category')

@section('content')
<h1 class="text-3xl font-extrabold mb-6">Edit Category</h1>
<form action="{{ route('admin.categories.update', $category) }}" method="POST" class="max-w-xl space-y-5 p-6 rounded-2xl bg-white dark:bg-[#1A1917] border border-[#1A1A1A]/10 dark:border-white/10 shadow-sm">
    @csrf @method('PUT')
    <div>
        <label class="block text-sm font-bold mb-1.5">Category Name</label>
        <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm">
    </div>
    <div>
        <label class="block text-sm font-bold mb-1.5">Type</label>
        <select name="type" required class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm">
            <option value="web" @selected(old('type', $category->type) === 'web')>Web</option>
            <option value="app" @selected(old('type', $category->type) === 'app')>App</option>
        </select>
    </div>
    <div>
        <label class="block text-sm font-bold mb-1.5">Sort Order</label>
        <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}" min="0" class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm">
    </div>
    <button type="submit" class="px-6 py-3 rounded-xl bg-[#B8965A] text-[#1A1A1A] font-extrabold hover:bg-[#9A7B45] cursor-pointer">Update Category</button>
</form>
@endsection
