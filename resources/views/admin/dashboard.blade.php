@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')
<h1 class="text-3xl font-extrabold mb-8">Dashboard</h1>

<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-10">
    <div class="p-6 rounded-2xl bg-white dark:bg-[#1A1917] border border-[#1A1A1A]/10 dark:border-white/10 shadow-sm">
        <p class="text-xs font-bold uppercase text-[#1A1A1A]/60 dark:text-[#1A1A1A]/60 dark:text-white/60">Projects</p>
        <p class="text-3xl font-extrabold text-[#B8965A] dark:text-[#FFD43B] mt-2">{{ $stats['projects'] }}</p>
    </div>
    <div class="p-6 rounded-2xl bg-white dark:bg-[#1A1917] border border-[#1A1A1A]/10 dark:border-white/10 shadow-sm">
        <p class="text-xs font-bold uppercase text-[#1A1A1A]/60 dark:text-[#1A1A1A]/60 dark:text-white/60">Services</p>
        <p class="text-3xl font-extrabold text-[#B8965A] dark:text-[#B8965A] mt-2">{{ $stats['services'] }}</p>
    </div>
    <div class="p-6 rounded-2xl bg-white dark:bg-[#1A1917] border border-[#1A1A1A]/10 dark:border-white/10 shadow-sm">
        <p class="text-xs font-bold uppercase text-[#1A1A1A]/60 dark:text-[#1A1A1A]/60 dark:text-white/60">Skills</p>
        <p class="text-3xl font-extrabold mt-2">{{ $stats['skills'] }}</p>
    </div>
    <div class="p-6 rounded-2xl bg-white dark:bg-[#1A1917] border border-[#1A1A1A]/10 dark:border-white/10 shadow-sm">
        <p class="text-xs font-bold uppercase text-[#1A1A1A]/60 dark:text-[#1A1A1A]/60 dark:text-white/60">Unread Messages</p>
        <p class="text-3xl font-extrabold text-emerald-600 dark:text-emerald-400 mt-2">{{ $stats['unread_messages'] }}</p>
    </div>
</div>

<div class="rounded-2xl bg-white dark:bg-[#1A1917] border border-[#1A1A1A]/10 dark:border-white/10 shadow-sm p-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-extrabold">Recent Messages</h2>
        <a href="{{ route('admin.messages.index') }}" class="text-sm font-bold text-[#B8965A] dark:text-[#B8965A] hover:underline">View All &rarr;</a>
    </div>
    @forelse($recentMessages as $msg)
        <a href="{{ route('admin.messages.show', $msg) }}" class="flex items-center justify-between py-3 border-b border-[#1A1A1A]/10 dark:border-white/10 last:border-0 hover:bg-[#1A1A1A]/5 dark:hover:bg-white/5 px-2 rounded-lg">
            <div>
                <p class="font-bold text-sm">{{ $msg->name }} <span class="text-[#1A1A1A]/50 dark:text-[#1A1A1A]/50 dark:text-white/50 font-normal">({{ $msg->email }})</span></p>
                <p class="text-xs text-[#1A1A1A]/60 dark:text-[#1A1A1A]/60 dark:text-white/60">{{ $msg->subject ?: 'No subject' }}</p>
            </div>
            <span class="text-xs font-bold {{ $msg->is_read ? 'text-[#1A1A1A]/40 dark:text-white/40' : 'text-[#B8965A] dark:text-[#FFD43B]' }}">
                {{ $msg->is_read ? 'Read' : 'New' }}
            </span>
        </a>
    @empty
        <p class="text-sm text-[#1A1A1A]/60 dark:text-[#1A1A1A]/60 dark:text-white/60">No messages yet.</p>
    @endforelse
</div>
@endsection
