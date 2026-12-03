<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $event->title }} | Event Kampus</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>

<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">

{{-- NAVBAR --}}
<nav class="border-b border-slate-200 bg-white">

    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4">

        <a href="{{ route('home') }}"
           class="flex items-center gap-2 text-lg font-extrabold text-indigo-700">

            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-white">
                E
            </span>

            Event Kampus

        </a>

        <div class="flex items-center gap-3 text-sm font-semibold">

            <a href="{{ route('home') }}"
               class="text-slate-600 hover:text-indigo-700">
                Semua Event
            </a>

            @auth

                <span class="hidden text-slate-500 sm:inline">
                    {{ auth()->user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="rounded-lg border border-slate-300 px-3 py-2 hover:bg-slate-100">
                        Logout
                    </button>
                </form>

            @else

                <a href="{{ route('login') }}"
                   class="rounded-lg bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">
                    Login
                </a>

            @endauth

        </div>
    </div>
</nav>

{{-- DETAIL EVENT --}}
<main class="mx-auto max-w-5xl px-4 py-8 sm:py-12">

    <a href="{{ route('home') }}"
       class="text-sm font-semibold text-indigo-700 hover:text-indigo-900">
        ← Kembali ke daftar event
    </a>

    {{-- Pesan sukses --}}
    @if (session('success'))

        <div class="mt-5 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            {{ session('success') }}
        </div>

    @endif

    {{-- Pesan error --}}
    @if (session('error'))

        <div class="mt-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            {{ session('error') }}
        </div>

    @endif

    <article class="mt-6 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

        {{-- POSTER EVENT --}}
        @if ($event->poster)

            <img
                src="{{ asset('storage/' . $event->poster) }}"
                alt="Poster {{ $event->title }}"
                class="max-h-[480px] w-full bg-slate-100 object-contain">

        @else

            <div class="flex h-64 items-center justify-center bg-gradient-to-br from-indigo-100 to-violet-200 text-7xl">
                🎓
            </div>

        @endif

        <div class="p-6 sm:p-9">

            {{-- KATEGORI --}}
            <span class="inline-flex rounded-full bg-indigo-50 px-3 py-1 text-xs font-extrabold text-indigo-700">
                {{ $event->category?->name ?? 'Umum' }}
            </span>

            {{-- JUDUL --}}
            <h1 class="mt-4 text-3xl font-extrabold leading-tight sm:text-4xl">
                {{ $event->title }}
            </h1>

            {{-- INFORMASI EVENT --}}
            <div class="mt-6 grid gap-4 rounded-2xl bg-slate-50 p-5 sm:grid-cols-2">

                <div>
                    <p class="text-xs font-bold uppercase tracking-wide text-slate-400">
                        Tanggal dan waktu
                    </p>

                    <p class="mt-1 font-semibold">
                        {{ $event->date->translatedFormat('l, d F Y') }}
                    </p>

                    <p class="text-sm text-slate-600">
                        {{ $event->date->format('H:i') }} WIB
                    </p>
                </div>

                <div>
                    <p class="text-xs font-bold uppercase tracking-wide text-slate-400">
                        Lokasi
                    </p>

                    <p class="mt-1 font-semibold">
                        {{ $event->location }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-bold uppercase tracking-wide text-slate-400">
                        Kuota peserta
                    </p>

                    <p class="mt-1 font-semibold">
                        {{ $event->quota }} orang
                    </p>
                </div>

                <div>
                    <p class="text-xs font-bold uppercase tracking-wide text-slate-400">
                        Sisa kuota
                    </p>

                    <p class="mt-1 font-semibold {{ $sisaKuota === 0 ? 'text-red-600' : 'text-green-700' }}">
                        {{ $sisaKuota }} tempat tersedia
                    </p>
                </div>

            </div>

            {{-- DESKRIPSI --}}
            <section class="mt-8">

                <h2 class="text-xl font-extrabold">
                    Deskripsi Event
                </h2>

                <div class="mt-3 whitespace-pre-line leading-7 text-slate-600">
                    {{ $event->description }}
                </div>

            </section>

            {{-- KONDISI PENDAFTARAN --}}
            @php
                $eventSudahLewat = $event->date->isPast();

                $kuotaPenuh = $sisaKuota <= 0;
            @endphp

            <section class="mt-9 rounded-2xl border border-slate-200 p-5">

                <h2 class="text-lg font-extrabold">
                    Pendaftaran Event
                </h2>

                {{-- EVENT SUDAH LEWAT --}}
                @if ($eventSudahLewat)

                    <p class="mt-2 text-sm text-red-700">
                        Pendaftaran tidak tersedia karena event sudah berlangsung atau melewati tanggal pelaksanaan.
                    </p>

                    <button type="button" disabled
                            class="mt-4 w-full cursor-not-allowed rounded-xl bg-slate-300 px-5 py-3 font-bold text-slate-600">
                        Event Sudah Lewat
                    </button>

                {{-- KUOTA PENUH --}}
                @elseif ($kuotaPenuh)

                    <p class="mt-2 text-sm text-red-700">
                        Maaf, kuota peserta untuk event ini sudah penuh.
                    </p>

                    <button type="button" disabled
                            class="mt-4 w-full cursor-not-allowed rounded-xl bg-slate-300 px-5 py-3 font-bold text-slate-600">
                        Kuota Penuh
                    </button>

                {{-- PENGUNJUNG --}}
                @else

                    @guest

                        <p class="mt-2 text-sm text-slate-600">
                            Silakan login terlebih dahulu untuk mendaftar event ini.
                        </p>

                        <a href="{{ route('login') }}"
                           class="mt-4 block w-full rounded-xl bg-indigo-600 px-5 py-3 text-center font-bold text-white hover:bg-indigo-700">
                            Login untuk Daftar
                        </a>

                    @else

                        {{-- ADMIN --}}
                        @if (auth()->user()->role === 'admin')

                            <p class="mt-2 text-sm text-slate-600">
                                Akun admin tidak dapat mendaftar sebagai peserta event.
                            </p>

                            <button type="button" disabled
                                    class="mt-4 w-full cursor-not-allowed rounded-xl bg-slate-300 px-5 py-3 font-bold text-slate-600">
                                Khusus Akun Peserta
                            </button>

                        {{-- USER --}}
                        @elseif (Route::has('events.register'))

                            <p class="mt-2 text-sm text-slate-600">
                                Kuota masih tersedia. Kamu dapat melanjutkan pendaftaran.
                            </p>

                            <form method="POST"
                                  action="{{ route('events.register', $event) }}"
                                  class="mt-4">

                                @csrf

                                <button type="submit"
                                        class="w-full rounded-xl bg-indigo-600 px-5 py-3 font-bold text-white hover:bg-indigo-700">
                                    Daftar Event
                                </button>

                            </form>

                        {{-- ROUTE ORI BELUM TERSEDIA --}}
                        @else

                            <p class="mt-2 text-sm text-amber-700">
                                Fitur proses pendaftaran sedang disiapkan dan akan dihubungkan setelah route pendaftaran tersedia.
                            </p>

                            <button type="button" disabled
                                    class="mt-4 w-full cursor-not-allowed rounded-xl bg-slate-300 px-5 py-3 font-bold text-slate-600">
                                Pendaftaran Segera Dibuka
                            </button>

                        @endif

                    @endguest

                @endif

            </section>

        </div>
    </article>

</main>

{{-- FOOTER --}}
<footer class="mt-8 border-t border-slate-200 bg-white py-6 text-center text-sm text-slate-500">
    &copy; {{ date('Y') }} Event Kampus. All rights reserved.
</footer>

</body>
</html>
