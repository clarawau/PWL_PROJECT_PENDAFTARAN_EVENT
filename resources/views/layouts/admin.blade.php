<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - Event Kampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    <nav class="sticky top-0 z-10 bg-white/90 backdrop-blur border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 h-16 flex justify-between items-center">
            <div class="flex items-center gap-6">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 font-bold text-lg text-indigo-600">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-600 text-white">E</span>
                    Admin
                </a>
                <div class="flex items-center gap-4 text-sm font-medium">
                    <a href="{{ route('admin.dashboard') }}"
                       class="{{ request()->routeIs('admin.dashboard') ? 'text-indigo-600' : 'text-slate-600 hover:text-indigo-600' }}">Dashboard</a>
                    <a href="{{ route('admin.categories.index') }}"
                       class="{{ request()->routeIs('admin.categories.*') ? 'text-indigo-600' : 'text-slate-600 hover:text-indigo-600' }}">Kategori</a>
                    <a href="{{ route('admin.events.index') }}"
                       class="{{ request()->routeIs('admin.events.*') ? 'text-indigo-600' : 'text-slate-600 hover:text-indigo-600' }}">Event</a>
                    <a href="{{ route('admin.registrations.index') }}"
                       class="{{ request()->routeIs('admin.registrations.*') ? 'text-indigo-600' : 'text-slate-600 hover:text-indigo-600' }}">Pendaftar</a>
                    <a href="{{ route('admin.users.index') }}"
                       class="{{ request()->routeIs('admin.users.*') ? 'text-indigo-600' : 'text-slate-600 hover:text-indigo-600' }}">Users</a>
                </div>
            </div>

            <div class="flex items-center gap-3 text-sm font-medium">
                <a href="{{ route('home') }}" class="text-slate-600 hover:text-indigo-600">Lihat Situs</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-lg border border-slate-300 px-3 py-1.5 hover:bg-slate-100">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-10">
        @yield('content')
    </main>

</body>
</html>