@extends('layouts.admin')

@section('title', 'Kelola Event')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap justify-between items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Kelola Event</h1>
            <p class="text-sm text-slate-500">Tambah, ubah, dan kelola seluruh data event beserta posternya.</p>
        </div>
        <a href="{{ route('admin.events.create') }}"
           class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700">
            + Tambah Event
        </a>
    </div>

    @if (session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Pencarian Judul & Filter Kategori -->
    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
        <form id="event-search" method="GET" action="{{ route('admin.events.index') }}" class="flex flex-wrap gap-3">
            <input type="text" name="q" value="{{ request('q') }}"
                   placeholder="Cari judul event..."
                   class="border border-slate-300 rounded-lg px-3 py-2 text-sm w-full sm:w-72 focus:outline-none focus:ring-2 focus:ring-indigo-500">

            <select name="category"
                    class="border border-slate-300 rounded-lg px-3 py-2 text-sm w-full sm:w-56 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">-- Semua Kategori --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit"
                    class="px-4 py-2 bg-slate-800 text-white text-sm font-medium rounded-lg hover:bg-slate-700">
                Filter
            </button>

            <a id="event-reset" href="{{ route('admin.events.index') }}"
               class="{{ request('q') || request('category') ? '' : 'hidden' }} px-4 py-2 bg-slate-100 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-200">
                Reset
            </a>
        </form>
    </div>

    <!-- Tabel Event -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Poster</th>
                        <th class="px-4 py-3 text-left font-semibold">Judul & Kategori</th>
                        <th class="px-4 py-3 text-left font-semibold">Tanggal</th>
                        <th class="px-4 py-3 text-left font-semibold">Lokasi</th>
                        <th class="px-4 py-3 text-left font-semibold">Kuota</th>
                        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($events as $event)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if ($event->poster)
                                    <img src="{{ asset('storage/' . $event->poster) }}" alt="{{ $event->title }}"
                                         class="h-14 w-20 object-cover rounded-lg border border-slate-200">
                                @else
                                    <div class="h-14 w-20 bg-slate-100 rounded-lg border border-slate-200 flex items-center justify-center text-xs text-slate-400">
                                        No Poster
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-900">{{ $event->title }}</div>
                                <span class="inline-block mt-1 px-2 py-0.5 text-xs font-medium bg-indigo-50 text-indigo-700 rounded">
                                    {{ $event->category->name ?? '-' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-slate-600">
                                {{ $event->date->format('d M Y, H:i') }}
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $event->location }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-slate-600">
                                {{ $event->registrations_count }} / {{ $event->quota }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-right font-medium space-x-3">
                                <a href="{{ route('admin.events.show', $event) }}"
                                   class="text-emerald-600 hover:text-emerald-800">Detail</a>
                                <a href="{{ route('admin.events.edit', $event) }}"
                                   class="text-indigo-600 hover:text-indigo-800">Edit</a>
                                <form action="{{ route('admin.events.destroy', $event) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Yakin ingin menghapus event ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-800">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">
                                Belum ada data event.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-200">
            {{ $events->links() }}
        </div>
    </div>
</div>

{{-- Live search event admin: filter tanpa reload halaman --}}
<script>
(function () {
    var form  = document.getElementById('event-search');
    if (!form) return;

    var input = form.querySelector('input[name="q"]');
    var select = form.querySelector('select[name="category"]');
    var reset = document.getElementById('event-reset');
    var timer = null, controller = null;

    // kartu tabel ada tepat setelah kartu pencarian
    function parts(root) {
        var f = root.querySelector('#event-search');
        var card = f ? f.closest('.bg-white').nextElementSibling : null;
        return {
            tbody: card ? card.querySelector('tbody') : null,
            pager: card ? card.querySelector('.border-t') : null
        };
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
                var now = parts(document), next = parts(doc);
                if (!now.tbody || !next.tbody) { window.location.href = url; return; }

                now.tbody.innerHTML = next.tbody.innerHTML;
                if (now.pager && next.pager) now.pager.innerHTML = next.pager.innerHTML;

                history.replaceState(null, '', url);
                var filtered = input.value.trim() !== '' || select.value !== '';
                reset.classList.toggle('hidden', !filtered);
            })
            .catch(function () { /* dibatalkan karena ada ketikan baru */ });
    }

    input.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(load, 150);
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
@endsection