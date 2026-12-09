<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Event Kampus') - Event Kampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    {{-- Navbar --}}
    <nav class="sticky top-0 z-10 bg-white/90 backdrop-blur border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 h-16 flex justify-between items-center">
            <a href="{{ url('/') }}" class="flex items-center gap-2 font-bold text-lg text-indigo-600">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-600 text-white">E</span>
                Event Kampus
            </a>

            <div class="flex items-center gap-3 text-sm font-medium">
               @guest
    <a href="{{ route('login') }}" class="text-slate-600 hover:text-indigo-600">Login</a>
    <a href="{{ route('register') }}" class="rounded-lg bg-indigo-600 px-4 py-1.5 text-white hover:bg-indigo-700">Daftar</a>
@endguest

@auth
    @if (auth()->user()->role === 'admin')
        <a href="{{ route('admin.dashboard') }}" class="text-slate-600 hover:text-indigo-600">Dashboard Admin</a>
    @else
        <a href="{{ route('my.registrations') }}" class="text-slate-600 hover:text-indigo-600">Pendaftaran Saya</a>
        <span class="text-slate-500">{{ auth()->user()->name }}</span>
    @endif

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="rounded-lg border border-slate-300 px-3 py-1.5 hover:bg-slate-100">Logout</button>
    </form>
@endauth
            </div>
        </div>
    </nav>

    @if (session('success'))
        <div class="max-w-6xl mx-auto px-4 pt-4">
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">{{ session('success') }}</div>
        </div>
    @endif
    @if (session('error'))
    <div class="max-w-6xl mx-auto px-4 pt-4">
    <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
    </div>
    @endif

    @yield('content')

    <footer class="border-t border-slate-200 py-6 text-center text-sm text-slate-500">
        &copy; {{ date('Y') }} Event Kampus
    </footer>

</body>
</html>