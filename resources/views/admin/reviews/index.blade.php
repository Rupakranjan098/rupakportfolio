@extends('admin.layouts.app')
@section('title', 'Client Reviews')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-extrabold">Client Reviews</h1>
    <a href="{{ route('admin.reviews.create') }}" class="px-5 py-2.5 rounded-xl bg-[#B8965A] text-white text-sm font-extrabold hover:bg-[#2519B8]">+ New Review</a>
</div>

<div class="rounded-2xl bg-white dark:bg-[#1A1917] border border-[#1A1A1A]/10 dark:border-white/10 shadow-sm overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="border-b border-[#1A1A1A]/10 dark:border-white/10 text-xs uppercase text-[#1A1A1A]/60 dark:text-[#1A1A1A]/60 dark:text-white/60">
            <tr>
                <th class="p-4">Client</th>
                <th class="p-4">Rating</th>
                <th class="p-4">Status</th>
                <th class="p-4 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#1A1A1A]/10 dark:divide-white/10">
            @foreach($reviews as $review)
                <tr>
                    <td class="p-4 font-bold">{{ $review->name }} <span class="text-[#1A1A1A]/50 dark:text-white/50 font-normal block text-xs">{{ $review->role }}</span></td>
                    <td class="p-4 text-[#FFD43B] font-bold">{{ $review->rating }}/5</td>
                    <td class="p-4">{{ $review->is_active ? 'Active' : 'Hidden' }}</td>
                    <td class="p-4 text-right space-x-3">
                        <a href="{{ route('admin.reviews.edit', $review) }}" class="text-[#FFD43B] font-bold hover:underline">Edit</a>
                        <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" class="inline" onsubmit="return confirm('Delete this review?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-400 font-bold hover:underline cursor-pointer">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $reviews->links() }}</div>
@endsection
