@extends('layouts.admin')

@section('title', $user->name)

@section('content')
    <a href="{{ route('admin.users.index') }}" class="text-sm text-slate-500 hover:text-indigo-600">&larr; Kembali ke daftar user</a>

    <div class="mt-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold">{{ $user->name }}</h1>
                <p class="mt-1 text-slate-600">{{ $user->email }}</p>
            </div>
            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $user->role === 'admin' ? 'bg-violet-100 text-violet-700' : 'bg-slate-100 text-slate-600' }}">
                {{ ucfirst($user->role) }}
            </span>
        </div>
        <p class="mt-4 text-sm text-slate-500">Bergabung {{ $user->created_at?->format('d M Y, H:i') }}</p>
    </div>

    <h2 class="mt-8 text-lg font-bold">Riwayat Pendaftaran</h2>

    <div class="mt-3 overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-4 py-3">Event</th>
                    <th class="px-4 py-3">Tanggal Event</th>
                    <th class="px-4 py-3">Waktu Daftar</th>
                    <th class="px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($user->registrations as $registration)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $registration->event?->title ?? '(event dihapus)' }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $registration->event?->date?->format('d M Y, H:i') ?? '-' }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $registration->registered_at?->format('d M Y, H:i') ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600">{{ ucfirst($registration->status) }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-12 text-center text-slate-500">User ini belum mendaftar ke event apa pun.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection