@extends('layouts.user')

@section('title', 'Pendaftaran Saya')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold">Pendaftaran Saya</h1>
            <p class="mt-1 text-sm text-slate-500">Total {{ $registrations->total() }} pendaftaran.</p>
        </div>

        {{-- Filter status --}}
        <form method="GET" action="{{ route('my.registrations') }}" class="flex gap-2">
            <select name="status"
                    class="rounded-lg border border-slate-300 px-3 py-2 text sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo 500">
                    <option value="">Semua status</option>
                    <option value="pending" @selected($status === 'pending')>Menunggu</option>
                <option value="approved" @selected($status === 'approved')>Diterima</option>
                <option value="rejected" @selected($status === 'rejected')>Ditolak</option>
            </select>
            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Filter</button>
            @if ($status)
                <a href="{{ route('my.registrations') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-100">Reset</a>
            @endif
        </form>
    </div>
    <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-4 py-3">Event</th>
                    <th class="px-4 py-3">Tanggal Event</th>
                    <th class="px-4 py-3">Waktu Daftar</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($registrations as $registration)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <p class="font-medium">{{ $registration->event->title }}</p>
                            <p class="text-xs text-slate-500">
                                {{ $registration->event->category?->name ?? 'Umum' }} &bull; {{ $registration->event->location }}
                            </p>
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $registration->event->date->format('d M Y, H:i') }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $registration->registered_at?->format('d M Y, H:i') }}</td>
                        <td class="px-4 py-3"><x-status-badge :status="$registration->status" /></td>
                        <td class="px-4 py-3 text-right">
                            @if ($registration->status === 'pending')
                                <form method="POST" action="{{ route('registrations.destroy', $registration) }}"
                                      onsubmit="return confirm('Batalkan pendaftaran ke {{ addslashes($registration->event->title) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="fontsemibold text-red-600 hover:underline">Batal</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-12 text-center textslate-500">
                            @if ($status)
                                Tidak ada pendaftaran dengan status tersebut.
                            @else
                                Kamu belum mendaftar ke event apa pun.
                                <a href="{{ route('home') }}" class="fontsemibold text-indigo-600 hover:underline">Cari event</a>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $registrations->links() }}</div>
@endsection