@extends('admin.layouts.app')
@section('title', 'New Skill')

@section('content')
<h1 class="text-3xl font-extrabold mb-6">New Skill</h1>
<form action="{{ route('admin.skills.store') }}" method="POST" class="max-w-xl space-y-5 p-6 rounded-2xl bg-white dark:bg-[#1A1917] border border-[#1A1A1A]/10 dark:border-white/10 shadow-sm">
    @csrf
    <div>
        <label class="block text-sm font-bold mb-1.5">Name</label>
        <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm">
    </div>
    <div>
        <label class="block text-sm font-bold mb-1.5">Category</label>
        <input type="text" name="category" value="{{ old('category', 'Backend') }}" required class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm">
    </div>
    <div>
        <label class="block text-sm font-bold mb-1.5">Proficiency (1-100)</label>
        <input type="number" name="proficiency" min="1" max="100" value="{{ old('proficiency', 85) }}" required class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm">
    </div>
    <button type="submit" class="px-6 py-3 rounded-xl bg-[#B8965A] text-white font-extrabold hover:bg-[#2519B8] cursor-pointer">Save Skill</button>
</form>
@endsection
