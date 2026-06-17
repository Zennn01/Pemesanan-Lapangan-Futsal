<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Arena Futsal' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <div class="absolute inset-x-0 top-0 -z-10 h-80 bg-[radial-gradient(circle_at_top,#16a34a55,transparent_55%)]"></div>

    <header class="mx-auto flex max-w-6xl items-center justify-between px-4 py-5">
        <a href="{{ route('home') }}" class="text-lg font-bold tracking-tight text-white">Arena Futsal</a>
        <nav class="flex gap-3 text-sm text-slate-300">
            <a class="hover:text-emerald-300" href="{{ route('home') }}">Home</a>
            <a class="hover:text-emerald-300" href="{{ route('schedule.index') }}">Jadwal</a>
            <a class="hover:text-emerald-300" href="{{ route('admin.bookings.index') }}">Admin</a>
        </nav>
    </header>

    <main class="mx-auto max-w-6xl px-4 pb-16">
        @if (session('success'))
            <div class="mb-5 rounded-2xl border border-emerald-500/40 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-100">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 rounded-2xl border border-red-500/40 bg-red-500/10 px-4 py-3 text-sm text-red-100">
                {{ session('error') }}
            </div>
        @endif

        {{ $slot }}
    </main>
</body>
</html>
