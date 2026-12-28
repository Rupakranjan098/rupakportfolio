@extends('admin.layouts.app')
@section('title', 'Edit Review')

@section('content')
<h1 class="text-3xl font-extrabold mb-6">Edit Client Review</h1>
<form action="{{ route('admin.reviews.update', $review) }}" method="POST" class="max-w-xl space-y-5 p-6 rounded-2xl bg-white dark:bg-[#1A1917] border border-[#1A1A1A]/10 dark:border-white/10 shadow-sm">
    @csrf @method('PUT')
    <div>
        <label class="block text-sm font-bold mb-1.5">Client Name</label>
        <input type="text" name="name" value="{{ old('name', $review->name) }}" required class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm">
    </div>
    <div>
        <label class="block text-sm font-bold mb-1.5">Role / Company</label>
        <input type="text" name="role" value="{{ old('role', $review->role) }}" required class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm">
    </div>
    <div>
        <label class="block text-sm font-bold mb-1.5">Rating (1-5)</label>
        <input type="number" name="rating" min="1" max="5" value="{{ old('rating', $review->rating) }}" required class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm">
    </div>
    <div>
        <label class="block text-sm font-bold mb-1.5">Review Quote</label>
        <textarea name="quote" rows="4" required class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm">{{ old('quote', $review->quote) }}</textarea>
    </div>
    <label class="flex items-center gap-2 text-sm font-bold">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $review->is_active))>
        <span>Show on Home Page</span>
    </label>
    <button type="submit" class="px-6 py-3 rounded-xl bg-[#B8965A] text-white font-extrabold hover:bg-[#2519B8] cursor-pointer">Update Review</button>
</form>
@endsection
