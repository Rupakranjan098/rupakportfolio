@extends('layouts.app')

@section('title', 'Contact — ' . ($settings['site_name'] ?? 'Rupak Ranjan'))

@section('content')
<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="grid lg:grid-cols-12 gap-10 items-start">
        <div class="lg:col-span-5">
            <span class="inline-block px-3.5 py-1 rounded-full bg-[#B8965A]/15 text-[#B8965A] dark:bg-[#9A7B45]/20 dark:text-[#9A7B45] border border-[#B8965A]/30 text-xs font-extrabold uppercase tracking-wider mb-4">Contact</span>
            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-left">Let's Work Together</h1>
            <div class="mt-3 h-1 w-14 rounded-full bg-gradient-to-r from-[#B8965A] to-[#9A7B45]"></div>
            <p class="mt-4 text-[#1A1A1A]/80 dark:text-white/75 leading-relaxed">
                Available for freelance web applications, mobile apps, and UI/UX projects.
            </p>

            <div class="mt-8 space-y-4 text-sm">
                <div class="p-5 rounded-2xl bg-white/85 dark:bg-[#1A1917]/90 backdrop-blur-xl border border-[#1A1A1A]/10 dark:border-[#B8965A]/35 flex items-center gap-4">
                    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#B8965A]/15 text-[#B8965A] dark:bg-[#9A7B45]/20 dark:text-[#9A7B45]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </span>
                    <div>
                        <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#B8965A] dark:text-[#9A7B45]">Email</p>
                        <a href="mailto:{{ $settings['email'] ?? 'rupakranjanmohanta13@gmail.com' }}" class="font-bold mt-0.5 block hover:underline">
                            {{ $settings['email'] ?? 'rupakranjanmohanta13@gmail.com' }}
                        </a>
                    </div>
                </div>
                <div class="p-5 rounded-2xl bg-white/85 dark:bg-[#1A1917]/90 backdrop-blur-xl border border-[#1A1A1A]/10 dark:border-[#B8965A]/35 flex items-center gap-4">
                    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#B8965A]/15 text-[#B8965A] dark:bg-[#9A7B45]/20 dark:text-[#9A7B45]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </span>
                    <div>
                        <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#B8965A] dark:text-[#9A7B45]">Phone</p>
                        <a href="tel:{{ $settings['phone'] ?? '8249903916' }}" class="font-bold mt-0.5 block hover:underline">
                            {{ $settings['phone'] ?? '8249903916' }}
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-7">
            <div class="p-7 sm:p-9 rounded-3xl bg-white/85 dark:bg-[#1A1917]/90 backdrop-blur-xl border border-[#1A1A1A]/10 dark:border-[#B8965A]/40 shadow-[0_0_45px_rgba(184,150,90,0.16)]">
                @if(session('success'))
                    <div class="mb-6 p-4 rounded-2xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-800 dark:text-emerald-200 text-sm font-bold">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" class="space-y-5">
                    @csrf
                    {{-- Honeypot --}}
                    <div class="hidden" aria-hidden="true">
                        <label for="website">Website</label>
                        <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-xs font-extrabold uppercase tracking-wider mb-1.5 text-[#1A1A1A]/75 dark:text-white/75">Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                   class="w-full px-4 py-3 rounded-xl bg-[#FAF8F3]/70 dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm font-medium focus:border-[#B8965A] dark:focus:border-[#9A7B45] focus:outline-none">
                            @error('name') <p class="mt-1 text-xs text-red-600 dark:text-red-400 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-extrabold uppercase tracking-wider mb-1.5 text-[#1A1A1A]/75 dark:text-white/75">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                   class="w-full px-4 py-3 rounded-xl bg-[#FAF8F3]/70 dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm font-medium focus:border-[#B8965A] dark:focus:border-[#9A7B45] focus:outline-none">
                            @error('email') <p class="mt-1 text-xs text-red-600 dark:text-red-400 font-bold">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="subject" class="block text-xs font-extrabold uppercase tracking-wider mb-1.5 text-[#1A1A1A]/75 dark:text-white/75">Subject</label>
                        <input type="text" name="subject" id="subject" value="{{ old('subject') }}"
                               class="w-full px-4 py-3 rounded-xl bg-[#FAF8F3]/70 dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm font-medium focus:border-[#B8965A] dark:focus:border-[#9A7B45] focus:outline-none">
                        @error('subject') <p class="mt-1 text-xs text-red-600 dark:text-red-400 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="message" class="block text-xs font-extrabold uppercase tracking-wider mb-1.5 text-[#1A1A1A]/75 dark:text-white/75">Message</label>
                        <textarea name="message" id="message" rows="5" required
                                  class="w-full px-4 py-3 rounded-xl bg-[#FAF8F3]/70 dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm font-medium focus:border-[#B8965A] dark:focus:border-[#9A7B45] focus:outline-none">{{ old('message') }}</textarea>
                        @error('message') <p class="mt-1 text-xs text-red-600 dark:text-red-400 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="w-full sm:w-auto px-8 py-3.5 rounded-full bg-gradient-to-r from-[#B8965A] to-[#9A7B45] text-white text-sm font-extrabold shadow-[0_4px_20px_rgba(184,150,90,0.4)] hover:opacity-95 transition-opacity cursor-pointer">
                        Send Message &rarr;
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
