@extends('layouts.admin')

@section('title', 'Kelola Kategori')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap justify-between items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Kelola Kategori</h1>
            <p class="text-sm text-slate-500">Daftar kategori event yang tersedia di sistem.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}"
           class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700">
            + Tambah Kategori
        </a>
    </div>

    @if (session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl text-sm">
            {{ session('error') }}
        </div>
    @endif

    <!-- Pencarian Nama -->
    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
        <form id="category-search" method="GET" action="{{ route('admin.categories.index') }}" class="flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ request('q') }}"
                   placeholder="Cari nama kategori..."
                   class="border border-slate-300 rounded-lg px-3 py-2 text-sm w-full sm:w-80 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <button type="submit"
                    class="px-4 py-2 bg-slate-800 text-white text-sm font-medium rounded-lg hover:bg-slate-700">
                Cari
            </button>
            <a id="category-reset" href="{{ route('admin.categories.index') }}"
               class="{{ request('q') ? '' : 'hidden' }} px-4 py-2 bg-slate-100 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-200">
                Reset
            </a>
        </form>
    </div>

    <!-- Tabel Kategori -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold">No</th>
                        <th class="px-6 py-3 text-left font-semibold">Nama Kategori</th>
                        <th class="px-6 py-3 text-left font-semibold">Deskripsi</th>
                        <th class="px-6 py-3 text-left font-semibold">Jumlah Event</th>
                        <th class="px-6 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($categories as $index => $category)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 text-slate-500">{{ $categories->firstItem() + $index }}</td>
                            <td class="px-6 py-4 font-semibold text-slate-900">{{ $category->name }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $category->description ?? '-' }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $category->events_count }} event</td>
                            <td class="px-6 py-4 text-right font-medium space-x-3">
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                   class="text-indigo-600 hover:text-indigo-800">Edit</a>

                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-800">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                                Belum ada data kategori.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-200">
            {{ $categories->links() }}
        </div>
    </div>
</div>

{{-- Live search kategori: filter tanpa reload halaman --}}
<script>
(function () {
    var form  = document.getElementById('category-search');
    if (!form) return;

    var input = form.querySelector('input[name="q"]');
    var reset = document.getElementById('category-reset');
    var timer = null, controller = null;

    // kartu tabel ada tepat setelah kartu pencarian
    function parts(root) {
        var f = root.querySelector('#category-search');
        var card = f ? f.closest('.bg-white').nextElementSibling : null;
        return {
            tbody: card ? card.querySelector('tbody') : null,
            pager: card ? card.querySelector('.border-t') : null
        };
    }

    function buildUrl() {
        var q = input.value.trim();
        return form.action + (q !== '' ? '?q=' + encodeURIComponent(q) : '');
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
                reset.classList.toggle('hidden', input.value.trim() === '');
            })
            .catch(function () { /* dibatalkan karena ada ketikan baru */ });
    }

    input.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(load, 150);
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        clearTimeout(timer);
        load();
    });

    reset.addEventListener('click', function (e) {
        e.preventDefault();
        input.value = '';
        load();
    });
})();
</script>
@endsection