<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Event Kampus') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    <div class="grid min-h-screen lg:grid-cols-2">

        {{-- Panel kiri (hanya tampil di layar besar) --}}
        <div class="relative hidden overflow-hidden bg-gradient-to-br from-indigo-600 via-indigo-500 to-violet-600 p-12 text-white lg:flex lg:flex-col lg:justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-lg font-bold">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-white text-indigo-600">E</span>
                Event Kampus
            </a>

            <div>
                <p class="text-sm font-medium uppercase tracking-wider text-indigo-100">Seminar &bull; Workshop &bull; Lomba</p>
                <h2 class="mt-3 max-w-md text-4xl font-bold leading-tight">
                    Temukan event terbaru dan amankan tempatmu.
                </h2>
                <p class="mt-4 max-w-md text-indigo-100">
                    Daftar event dalam satu klik dan pantau status pendaftaranmu di satu tempat.
                </p>
            </div>

            <p class="text-sm text-indigo-200">&copy; {{ date('Y') }} Event Kampus</p>

            <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-white/10"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-16 h-80 w-80 rounded-full bg-white/10"></div>
        </div>

        {{-- Panel kanan (form) --}}
        <div class="flex items-center justify-center px-4 py-12">
            <div class="w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-8 flex items-center justify-center gap-2 text-lg font-bold text-indigo-600 lg:hidden">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-600 text-white">E</span>
                    Event Kampus
                </a>

                <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
                    {{ $slot }}
                </div>
            </div>
        </div>

    </div>
</body>
</html>