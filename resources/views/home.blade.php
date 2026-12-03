
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Event Kampus</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 antialiased">

{{-- NAVBAR --}}
<nav class="sticky top-0 z-20 border-b bg-white">
    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4">

        <a href="{{ route('home') }}"
           class="flex items-center gap-2 text-lg font-extrabold text-indigo-700">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-white">
                E
            </span>
            Event Kampus
        </a>

        <div class="flex items-center gap-3 text-sm font-semibold">

            @auth
                <span class="hidden sm:inline">
                    Halo, {{ auth()->user()->name }}
                </span>

                @if (auth()->user()->role === 'admin' && Route::has('admin.dashboard'))
                    <a href="{{ route('admin.dashboard') }}"
                       class="text-indigo-700">
                        Dashboard Admin
                    </a>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="rounded-lg border px-3 py-2 hover:bg-slate-100">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>

                <a href="{{ route('register') }}"
                   class="rounded-lg bg-indigo-600 px-4 py-2 text-white">
                    Daftar Akun
                </a>
            @endauth

        </div>
    </div>
</nav>

{{-- HERO --}}
<header class="bg-gradient-to-br from-indigo-700 to-violet-700 text-white">
    <div class="mx-auto max-w-6xl px-4 py-16 sm:py-20">

        <p class="text-sm font-semibold uppercase tracking-widest text-indigo-200">
            Seminar • Workshop • Lomba
        </p>

        <h1 class="mt-4 max-w-3xl text-4xl font-extrabold sm:text-5xl">
            Temukan Event Menarik dan Amankan Tempatmu.
        </h1>

        <p class="mt-5 max-w-2xl text-indigo-100">
            Jelajahi berbagai kegiatan kampus, temukan informasi lengkap,
            dan daftarkan dirimu pada event pilihan.
        </p>

        <a href="#daftar-event"
           class="mt-8 inline-block rounded-xl bg-white px-6 py-3 font-bold text-indigo-700">
            Jelajahi Event
        </a>

    </div>
</header>

{{-- DAFTAR EVENT --}}
<main id="daftar-event" class="mx-auto max-w-6xl px-4 py-12">

    <div class="mb-7">
        <h2 class="text-2xl font-extrabold sm:text-3xl">
            Event Mendatang
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Cari event berdasarkan judul, lokasi, atau kategori.
        </p>
    </div>

    {{-- PENCARIAN DAN FILTER --}}
    <form method="GET"
          action="{{ route('home') }}"
          class="mb-8 rounded-2xl border bg-white p-4 shadow-sm">

        <div class="grid gap-3 md:grid-cols-[1fr_260px_auto_auto]">

            <div>
                <label for="q" class="mb-1 block text-sm font-semibold">
                    Cari Event
                </label>

                <input
                    id="q"
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Masukkan judul atau lokasi..."
                    class="w-full rounded-xl border-slate-300 text-sm">
            </div>

            <div>
                <label for="category" class="mb-1 block text-sm font-semibold">
                    Kategori
                </label>

                <select id="category"
                        name="category"
                        class="w-full rounded-xl border-slate-300 text-sm">

                    <option value="">Semua Kategori</option>

                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected((string) request('category') === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="flex items-end">
                <button type="submit"
                        class="w-full rounded-xl bg-indigo-600 px-5 py-2.5 font-bold text-white hover:bg-indigo-700">
                    Cari
                </button>
            </div>

            <div class="flex items-end">
                <a href="{{ route('home') }}"
                   class="w-full rounded-xl border px-5 py-2.5 text-center font-bold hover:bg-slate-100">
                    Reset
                </a>
            </div>

        </div>
    </form>

    {{-- PESAN VALIDASI --}}
    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- INFORMASI HASIL --}}
    <div class="mb-5">
        <p class="text-sm text-slate-600">
            Menampilkan <strong>{{ $events->total() }}</strong> event

            @if ($keyword !== '')
                untuk pencarian
                <strong>"{{ $keyword }}"</strong>
            @endif
        </p>
    </div>

    {{-- KARTU EVENT --}}
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">

        @forelse ($events as $event)

            @php
                $totalPendaftar = (int) $event->registrations_count;
                $kuota = (int) $event->quota;

                $sisaKuota = max($kuota - $totalPendaftar, 0);

                $persentase = $kuota > 0
                    ? min(100, round(($totalPendaftar / $kuota) * 100))
                    : 100;
            @endphp

            <article class="flex flex-col overflow-hidden rounded-2xl border bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                {{-- POSTER --}}
                <a href="{{ route('events.show', $event) }}">

                    @if ($event->poster)
                        <img
                            src="{{ asset('storage/' . $event->poster) }}"
                            alt="Poster {{ $event->title }}"
                            class="h-48 w-full object-cover">
                    @else
                        <div class="flex h-48 items-center justify-center bg-indigo-100 text-5xl">
                            🎓
                        </div>
                    @endif

                </a>

                <div class="flex flex-1 flex-col p-5">

                    {{-- KATEGORI --}}
                    <span class="self-start rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-700">
                        {{ $event->category?->name ?? 'Umum' }}
                    </span>

                    {{-- JUDUL --}}
                    <h3 class="mt-3 text-lg font-extrabold">
                        <a href="{{ route('events.show', $event) }}"
                           class="hover:text-indigo-700">
                            {{ $event->title }}
                        </a>
                    </h3>

                    {{-- TANGGAL DAN LOKASI --}}
                    <div class="mt-3 space-y-2 text-sm text-slate-500">

                        <p>
                            📅
                            {{ $event->date
                                ? \Carbon\Carbon::parse($event->date)->translatedFormat('d F Y, H:i')
                                : '-' }}
                            WIB
                        </p>

                        <p>
                            📍 {{ $event->location }}
                        </p>

                    </div>

                    {{-- KUOTA --}}
                    <div class="mt-5">

                        <div class="flex justify-between text-xs">
                            <span>Sisa Kuota</span>

                            <strong class="{{ $sisaKuota === 0 ? 'text-red-600' : 'text-slate-800' }}">
                                {{ $sisaKuota }} dari {{ $kuota }}
                            </strong>
                        </div>

                        <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100">
                            <div
                                class="h-full rounded-full {{ $sisaKuota === 0 ? 'bg-red-500' : 'bg-indigo-600' }}"
                                style="width: {{ $persentase }}%">
                            </div>
                        </div>

                    </div>

                    {{-- TOMBOL DETAIL --}}
                    <a href="{{ route('events.show', $event) }}"
                       class="mt-auto block pt-5">

                        <span class="block rounded-xl bg-indigo-600 px-4 py-3 text-center text-sm font-bold text-white hover:bg-indigo-700">
                            Lihat Detail
                        </span>

                    </a>

                </div>
            </article>

        @empty

            {{-- EVENT TIDAK DITEMUKAN --}}
            <div class="col-span-full rounded-2xl border border-dashed bg-white px-5 py-16 text-center">

                <div class="text-5xl">🔎</div>

                <h3 class="mt-4 text-lg font-extrabold">
                    Event Tidak Ditemukan
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    Coba gunakan kata kunci lain atau ubah kategori.
                </p>

                <a href="{{ route('home') }}"
                   class="mt-5 inline-block rounded-xl bg-indigo-600 px-5 py-2.5 font-bold text-white">
                    Reset Pencarian
                </a>

            </div>

        @endforelse

    </div>

    {{-- PAGINATION --}}
    <div class="mt-8">
        {{ $events->onEachSide(1)->links() }}
    </div>

</main>

{{-- CARA MENDAFTAR --}}
<section class="border-t bg-white">
    <div class="mx-auto max-w-6xl px-4 py-12">

        <h2 class="text-center text-2xl font-extrabold">
            Cara Mendaftar
        </h2>

        <div class="mt-8 grid gap-7 text-center sm:grid-cols-3">

            <div>
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-indigo-100 font-extrabold text-indigo-700">
                    1
                </div>
                <h3 class="mt-3 font-bold">Buat Akun</h3>
                <p class="mt-1 text-sm text-slate-500">
                    Daftar dan login terlebih dahulu.
                </p>
            </div>

            <div>
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-indigo-100 font-extrabold text-indigo-700">
                    2
                </div>
                <h3 class="mt-3 font-bold">Pilih Event</h3>
                <p class="mt-1 text-sm text-slate-500">
                    Baca detail event dan periksa kuotanya.
                </p>
            </div>

            <div>
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-indigo-100 font-extrabold text-indigo-700">
                    3
                </div>
                <h3 class="mt-3 font-bold">Daftar Event</h3>
                <p class="mt-1 text-sm text-slate-500">
                    Daftar dan pantau status pendaftaranmu.
                </p>
            </div>

        </div>
    </div>
</section>

{{-- FOOTER --}}
<footer class="border-t py-6 text-center text-sm text-slate-500">
    &copy; {{ date('Y') }} Event Kampus. All rights reserved.
</footer>

</body>
</html>