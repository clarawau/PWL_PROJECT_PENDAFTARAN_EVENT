<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Event Kampus</title>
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
    <a href="{{ route('login') }}" class="text-slate-600 hover:text-indigo-600">Masuk</a>
    <a href="{{ route('register') }}" class="rounded-lg bg-indigo-600 px-4 py-1.5 text-white hover:bg-indigo-700">Daftar Akun</a>
@endguest

@auth
    @if (auth()->user()->role === 'admin')
        <a href="{{ route('admin.dashboard') }}" class="text-slate-600 hover:text-indigo-600">Dashboard Admin</a>
    @else
        <a href="{{ route('my.registrations') }}" class="text-slate-600 hover:text indigo-600">Pendaftaran Saya</a>
        <span class="text-slate-500">{{ auth()->user()->name }}</span>
    @endif

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="rounded-lg border border-slate-300 px-3 py-1.5 hover:bg-slate-100">Keluar</button>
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

    {{-- Hero --}}
    <header class="bg-gradient-to-br from-indigo-600 via-indigo-500 to-violet-600 text-white">
        <div class="max-w-6xl mx-auto px-4 py-16 sm:py-20">
            <p class="text-indigo-100 text-sm font-medium uppercase tracking-wider">Seminar &bull; Workshop &bull; Lomba</p>
            <h1 class="mt-3 text-3xl sm:text-5xl font-bold leading-tight max-w-2xl">
                Temukan event terbaru dan amankan tempatmu.
            </h1>
            <p class="mt-4 text-indigo-100 max-w-xl">
                Lihat jadwal event, daftar dalam satu klik, dan pantau status pendaftaranmu di satu tempat.
            </p>
            <a href="#event" class="mt-8 inline-block rounded-lg bg-white px-6 py-3 font-semibold text-indigo-700 shadow hover:bg-indigo-50">
                Lihat Event
            </a>
        </div>
    </header>

    {{-- Daftar event --}}
    <main id="event" class="max-w-6xl mx-auto px-4 py-12">
        <div class="flex items-end justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold">Event mendatang</h2>
                <p class="text-slate-500 text-sm mt-1">Daftar sebelum kuota penuh.</p>
            </div>
        </div>

        {{-- Pencarian dan filter (grc) --}}
        <form id="search-form" method="GET" action="{{ route('home') }}" class="mb-8 flex flex-col gap-3 sm:flex-row">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul atau lokasi..."
                   class="flex-1 rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
            <select name="category" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Cari</button>
            <a id="search-reset" href="{{ route('home') }}" class="{{ request()->filled('q') || request()->filled('category') ? '' : 'hidden' }} rounded-lg border border-slate-300 px-5 py-2.5 text-center text-sm font-semibold text-slate-600 hover:bg-slate-100">Reset</a>
        </form>


        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($events as $event)
                @php
                    $sisa = max($event->quota - $event->registrations_count, 0);
                    $persen = $event->quota > 0 ? min(100, round($event->registrations_count / $event->quota * 100)) : 0;
                    $detailUrl = Route::has('events.show') ? route('events.show', $event) : '#';
                @endphp

                <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                    {{-- Poster --}}
                    @if ($event->poster)
                        <img src="{{ asset('storage/'.$event->poster) }}" alt="{{ $event->title }}" class="h-44 w-full object-cover">
                    @else
                        <div class="h-44 w-full bg-gradient-to-br from-indigo-100 to-violet-200 flex items-center justify-center text-5xl">
                            🎓
                        </div>
                    @endif

                    <div class="flex flex-1 flex-col p-5">
                        <span class="self-start rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
                            {{ $event->category?->name ?? 'Umum' }}
                        </span>

                        <h3 class="mt-3 text-lg font-semibold leading-snug group-hover:text-indigo-600">
                            {{ $event->title }}
                        </h3>

                        <ul class="mt-3 space-y-1 text-sm text-slate-500">
                            <li>📅 {{ $event->date->format('d M Y, H:i') }}</li>
                            <li>📍 {{ $event->location }}</li>
                        </ul>

                        {{-- Kuota --}}
                        <div class="mt-4">
                            <div class="flex justify-between text-xs text-slate-500">
                                <span>Sisa kuota</span>
                                <span class="font-semibold {{ $sisa === 0 ? 'text-red-600' : 'text-slate-700' }}">
                                    {{ $sisa }} / {{ $event->quota }}
                                </span>
                            </div>
                            <div class="mt-1 h-2 w-full overflow-hidden rounded-full bg-slate-100">
                                  <div class="h-full rounded-full {{ $sisa === 0 ? 'bg-red-500' : 'bg-indigo-500' }}"
                                      @style(['width' => $persen . '%'])></div>
                            </div>
                        </div>

                        <div class="mt-auto space-y-2 pt-5">
                            @if (Route::has('events.show'))
                                <a href="{{ route('events.show', $event) }}"class="block w-full rounded-lg border border-indigo-200 py-2.5 text-center text-sm font-semibold text-indigo-600 hover:bg-indigo-50">Lihat Detail</a>
                            @endif
                            @include('partials.register-button', ['event' => $event])
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white py-16 text-center">
                    <p class="text-4xl">📭</p>
                    @if (request()->filled('q') || request()->filled('category'))
                        <p class="mt-3 font-semibold">Event tidak ditemukan</p>
                        <p class="text-sm text-slate-500">Coba kata kunci atau kategori lain.</p>
                        <a href="{{ route('home') }}" class="mt-4 inline-block rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100">Reset</a>
                    @else
                    <p class="mt-3 font-semibold">Belum ada event yang akan datang</p>
                    <p class="text-sm text-slate-500">Cek lagi nanti ya.</p>
                    @endif
                </div>
            @endforelse
        </div>

        <div class="mt-8">{{ $events->links() }}</div>
    </main>

    {{-- Cara daftar --}}
    <section class="bg-white border-t border-slate-200">
        <div class="max-w-6xl mx-auto px-4 py-12">
            <h2 class="text-2xl font-bold text-center">Cara mendaftar</h2>
            <div class="mt-8 grid gap-6 sm:grid-cols-3 text-center">
                <div>
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-indigo-100 text-lg font-bold text-indigo-600">1</div>
                    <h3 class="mt-3 font-semibold">Buat akun</h3>
                    <p class="text-sm text-slate-500">Daftar dan Masuk terlebih dahulu.</p>
                </div>
                <div>
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-indigo-100 text-lg font-bold text-indigo-600">2</div>
                    <h3 class="mt-3 font-semibold">Pilih event</h3>
                    <p class="text-sm text-slate-500">Buka detail event lalu klik daftar.</p>
                </div>
                <div>
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-indigo-100 text-lg font-bold text-indigo-600">3</div>
                    <h3 class="mt-3 font-semibold">Pantau status</h3>
                    <p class="text-sm text-slate-500">Lihat hasil pendaftaranmu di riwayat.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="border-t border-slate-200 py-6 text-center text-sm text-slate-500">
        &copy; {{ date('Y') }} Event Kampus
    </footer>

    {{-- Live search (grc): filter event tanpa reload halaman --}}
    <script>
    (function () {
        var form  = document.getElementById('search-form');
        if (!form) return;

        var input = form.querySelector('input[name="q"]');
        var select = form.querySelector('select[name="category"]');
        var reset = document.getElementById('search-reset');
        var timer = null, controller = null;

        // grid event tepat setelah form, pagination tepat setelah grid
        function targets(root) {
            var f = root.querySelector('#search-form');
            var grid = f ? f.nextElementSibling : null;
            var pager = grid ? grid.nextElementSibling : null;
            return { grid: grid, pager: pager };
        }

        function buildUrl() {
            var params = new URLSearchParams();
            if (input.value.trim() !== '') params.set('q', input.value.trim());
            if (select.value !== '') params.set('category', select.value);
            var qs = params.toString();
            return form.action + (qs ? '?' + qs : '');
        }

        function load() {
            var url = buildUrl();
            if (controller) controller.abort();
            controller = new AbortController();

            fetch(url, { signal: controller.signal, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(function (r) { return r.text(); })
                .then(function (html) {
                    var doc = new DOMParser().parseFromString(html, 'text/html');
                    var now = targets(document), next = targets(doc);
                    if (!now.grid || !next.grid) { window.location.href = url; return; }

                    now.grid.innerHTML = next.grid.innerHTML;
                    if (now.pager && next.pager) now.pager.innerHTML = next.pager.innerHTML;

                    history.replaceState(null, '', url);
                    var filtered = input.value.trim() !== '' || select.value !== '';
                    reset.classList.toggle('hidden', !filtered);
                })
                .catch(function (e) { /* request dibatalkan karena ada ketikan baru */ });
        }

        input.addEventListener('input', function () {
            clearTimeout(timer);
            timer = setTimeout(load, 200); // jeda 200 ms supaya tidak request tiap huruf
        });
        select.addEventListener('change', load);

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            clearTimeout(timer);
            load();
        });

        reset.addEventListener('click', function (e) {
            e.preventDefault();
            input.value = '';
            select.value = '';
            load();
        });
    })();
    </script>

</body>
</html>