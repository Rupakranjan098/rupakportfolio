@extends('admin.layouts.app')
@section('title', 'Messages')

@section('content')
<h1 class="text-3xl font-extrabold mb-6">Contact Messages</h1>

<div class="rounded-2xl bg-white dark:bg-[#1A1917] border border-[#1A1A1A]/10 dark:border-white/10 shadow-sm overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="border-b border-[#1A1A1A]/10 dark:border-white/10 text-xs uppercase text-[#1A1A1A]/60 dark:text-[#1A1A1A]/60 dark:text-white/60">
            <tr>
                <th class="p-4">From</th>
                <th class="p-4">Subject</th>
                <th class="p-4">Status</th>
                <th class="p-4">Date</th>
                <th class="p-4 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#1A1A1A]/10 dark:divide-white/10">
            @forelse($messages as $msg)
                <tr>
                    <td class="p-4 font-bold">{{ $msg->name }} <span class="text-[#1A1A1A]/50 dark:text-white/50 font-normal block text-xs">{{ $msg->email }}</span></td>
                    <td class="p-4">{{ $msg->subject ?: 'No subject' }}</td>
                    <td class="p-4">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $msg->is_read ? 'bg-white/10 text-[#1A1A1A]/60 dark:text-white/60' : 'bg-[#FFD43B] text-[#1A1A1A]' }}">
                            {{ $msg->is_read ? 'Read' : 'New' }}
                        </span>
                    </td>
                    <td class="p-4 text-[#1A1A1A]/60 dark:text-white/60 text-xs">{{ $msg->created_at->diffForHumans() }}</td>
                    <td class="p-4 text-right space-x-3">
                        <a href="{{ route('admin.messages.show', $msg) }}" class="text-[#FFD43B] font-bold hover:underline">Read</a>
                        <form action="{{ route('admin.messages.destroy', $msg) }}" method="POST" class="inline" onsubmit="return confirm('Delete this message?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-400 font-bold hover:underline cursor-pointer">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="p-6 text-center text-[#1A1A1A]/60 dark:text-white/60">No messages yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $messages->links() }}</div>
@endsection
