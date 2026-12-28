@extends('admin.layouts.app')
@section('title', 'Edit Service')

@section('content')
<h1 class="text-3xl font-extrabold mb-6">Edit Service</h1>
<form action="{{ route('admin.services.update', $service) }}" method="POST" class="max-w-xl space-y-5 p-6 rounded-2xl bg-white dark:bg-[#1A1917] border border-[#1A1A1A]/10 dark:border-white/10 shadow-sm">
    @csrf @method('PUT')
    <div>
        <label class="block text-sm font-bold mb-1.5">Title</label>
        <input type="text" name="title" value="{{ old('title', $service->title) }}" required class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm">
    </div>
    <div>
        <label class="block text-sm font-bold mb-1.5">Description</label>
        <textarea name="description" rows="4" required class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm">{{ old('description', $service->description) }}</textarea>
    </div>
    <button type="submit" class="px-6 py-3 rounded-xl bg-[#B8965A] text-white font-extrabold hover:bg-[#2519B8] cursor-pointer">Update Service</button>
</form>
@endsection
