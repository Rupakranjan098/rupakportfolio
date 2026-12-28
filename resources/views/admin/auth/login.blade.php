<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login — Rupak Ranjan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,600;12..96,700;12..96,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FAF8F3] dark:bg-[#111110] text-[#FAF8F3] flex items-center justify-center p-4">
    <div class="w-full max-w-md p-8 rounded-3xl bg-white dark:bg-[#1A1917] border border-[#B8965A]/40 shadow-[0_0_50px_rgba(184,150,90,0.2)]">
        <div class="flex items-center gap-3 mb-6">
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#B8965A] text-[#FFD43B] font-extrabold">RR</span>
            <div>
                <h1 class="text-2xl font-extrabold">Admin Login</h1>
                <p class="text-xs text-[#1A1A1A]/60 dark:text-white/60">Portfolio management</p>
            </div>
        </div>

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-bold mb-1.5">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                       class="w-full px-4 py-3 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm">
                @error('email') <p class="mt-1 text-xs text-red-400 font-bold">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-bold mb-1.5">Password</label>
                <input type="password" name="password" id="password" required
                       class="w-full px-4 py-3 rounded-xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 text-sm">
            </div>

            <label class="flex items-center gap-2 text-xs text-white/75">
                <input type="checkbox" name="remember" class="rounded">
                <span>Remember me</span>
            </label>

            <button type="submit" class="w-full py-3.5 rounded-xl bg-[#B8965A] text-white font-extrabold hover:bg-[#2519B8] transition-colors cursor-pointer">
                Sign In
            </button>
        </form>
    </div>
</body>
</html>
