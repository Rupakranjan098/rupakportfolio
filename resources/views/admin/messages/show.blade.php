@extends('admin.layouts.app')
@section('title', 'Read Message')

@section('content')
<a href="{{ route('admin.messages.index') }}" class="text-sm font-bold text-[#FFD43B] hover:underline mb-4 inline-block">&larr; Back to Messages</a>

<div class="max-w-2xl p-7 rounded-2xl bg-white dark:bg-[#1A1917] border border-[#1A1A1A]/10 dark:border-white/10 shadow-sm space-y-4">
    <div class="flex items-start justify-between gap-4 border-b border-white/10 pb-4">
        <div>
            <h1 class="text-2xl font-extrabold">{{ $message->subject ?: 'No subject' }}</h1>
            <p class="text-sm text-[#1A1A1A]/70 dark:text-white/70 mt-1">From: <strong>{{ $message->name }}</strong> ({{ $message->email }})</p>
        </div>
        <span class="text-xs text-[#1A1A1A]/50 dark:text-white/50">{{ $message->created_at->format('M d, Y H:i') }}</span>
    </div>

    <p class="text-white/85 leading-relaxed whitespace-pre-line">{{ $message->message }}</p>

    <div class="pt-4 border-t border-white/10 flex items-center gap-4">
        <a href="mailto:{{ $message->email }}" class="px-5 py-2.5 rounded-xl bg-[#B8965A] text-white text-sm font-extrabold hover:bg-[#2519B8]">Reply via Email</a>
    </div>
</div>
@endsection
