@extends('layouts.admin')

@section('title', 'Pendaftar')

@section('content')
    <div>
        <h1 class="text-2xl font-bold">Pendaftar Event</h1>
        <p class="mt-1 text-sm text-slate-500">Total {{ $registrations->total() }} pendaftaran.</p>
    </div>
    @if (session('success'))
        <div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif
    {{-- Pencarian + filter event + filter status --}}
    <div class="mt-6 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <form method="GET" action="{{ route('admin.registrations.index') }}" class="flex flex-wrap gap-3">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama peserta..."
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 sm:w-64">
            <select name="event"
                    class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">Semua event</option>
                @foreach ($events as $event)
                    <option value="{{ $event->id }}" @selected((string) $eventId === (string) $event->id)>{{ $event->title }}</option>
                @endforeach
            </select>
            <select name="status"
                    class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">Semua status</option>
                <option value="pending" @selected($status === 'pending')>Menunggu</option>
                <option value="approved" @selected($status === 'approved')>Diterima</option>
                <option value="rejected" @selected($status === 'rejected')>Ditolak</option>
            </select>
            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Cari</button>
            @if ($q !== '' || $eventId || $status)
                <a href="{{ route('admin.registrations.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate100">Reset</a>
            @endif
        </form>
    </div>
    <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-4 py-3">Peserta</th>
                    <th class="px-4 py-3">Event</th>
                    <th class="px-4 py-3">Waktu Daftar</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($registrations as $registration)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <p class="font-medium">{{ $registration->user->name }}</p>
                            <p class="text-xs text-slate-500">{{$registration->user->email }}</p>
                        </td>
                        <td class="px-4 py-3 text-slate-700">{{ $registration->event->title }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $registration->registered_at?->format('d M Y, H:i') }}</td>
                        <td class="px-4 py-3"><x-status-badge :status="$registration->status" /></td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('admin.registrations.show', $registration) }}" class="font-semibold text-indigo-600 hover:underline">Detail</a>
                                @if ($registration->status !== 'approved')
                                    <form method="POST" action="{{ route('admin.registrations.status', $registration) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="approved">
                                        <button type="submit" class="fontsemibold text-emerald-600 hover:underline">Terima</button>
                                    </form>
                                @endif
                                @if ($registration->status !== 'rejected')
                                    <form method="POST" action="{{ route('admin.registrations.status', $registration) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" class="font-semibold text-red-600 hover:underline">Tolak</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-12 text-center text-slate-500">Tidak ada pendaftar yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $registrations->links() }}</div>
@endsection