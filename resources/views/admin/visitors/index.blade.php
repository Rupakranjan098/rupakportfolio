@extends('admin.layouts.app')
@section('title', 'Unique Visitors')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-3xl font-extrabold">Unique Visitors</h1>
        <p class="text-sm text-[#1A1A1A]/60 dark:text-white/60 mt-1">Total unique IPs: <strong class="text-[#B8965A]">{{ $totalUnique }}</strong></p>
    </div>
</div>

<div class="rounded-2xl bg-white dark:bg-[#1A1917] border border-[#1A1A1A]/10 dark:border-white/10 shadow-sm overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="border-b border-[#1A1A1A]/10 dark:border-white/10 text-xs uppercase text-[#1A1A1A]/60 dark:text-[#1A1A1A]/60 dark:text-white/60">
            <tr>
                <th class="p-4">IP Address</th>
                <th class="p-4">Location</th>
                <th class="p-4">Page</th>
                <th class="p-4">Date</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#1A1A1A]/10 dark:divide-white/10">
            @forelse($visitors as $visitor)
                <tr>
                    <td class="p-4 font-mono text-xs">{{ $visitor->ip_address }}</td>
                    <td class="p-4 font-bold text-[#B8965A]">
                        {{ collect([$visitor->city, $visitor->region, $visitor->country])->filter()->implode(', ') ?: 'Unknown' }}
                    </td>
                    <td class="p-4 text-white/75">{{ $visitor->path }}</td>
                    <td class="p-4 text-[#1A1A1A]/60 dark:text-white/60 text-xs">{{ $visitor->created_at->diffForHumans() }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="p-6 text-center text-[#1A1A1A]/60 dark:text-white/60">No visitors recorded yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $visitors->links() }}</div>
@endsection
