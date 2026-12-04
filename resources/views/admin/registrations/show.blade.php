@extends('layouts.admin')

@section('title', 'Detail Pendaftar')

@section('content')

    <a href="{{ route('admin.registrations.index') }}" class="text-sm text-slate-500 hover:text-indigo-600">&larr; Kembali ke daftar pendaftar</a>
    @if (session('success'))
        <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif
    <div class="mt-4 grid gap-6 md:grid-cols-2">
        {{-- Data peserta --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-500">Peserta</h2>
            <p class="mt-3 text-xl font-bold">{{ $registration->user->name }}</p>
            <p class="text-slate-600">{{ $registration->user->email }}</p>
            <p class="mt-3 text-sm text-slate-500">
                Bergabung {{ $registration->user->created_at?->format('d M Y') }}
                &bull;
                <a href="{{ route('admin.users.show', $registration->user) }}" class="font-semibold text-indigo-600 hover:underline">Lihat profil</a>
            </p>
        </div>
        {{-- Data event --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-500">Event yang diikuti</h2>
            <p class="mt-3 text-xl font-bold">{{ $registration->event->title }}</p>
            <p class="text-sm text-slate-500">{{ $registration->event->category?->name ?? 'Umum' }}</p>
            <ul class="mt-3 space-y-1 text-sm text-slate-600">
                <li>📅{{ $registration->event->date->format('d M Y, H:i') }}

                </li>
                <li>📍{{ $registration->event->location }}</li>
            </ul>
            <a href="{{ route('admin.events.show', $registration->event) }}" class="mt-3 inline-block text-sm font-semibold text-indigo-600 hover:underline">Lihat detail event</a>
        </div>
    </div>
    {{-- Status + aksi --}}
    <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-500">Status pendaftaran</h2>
                <div class="mt-2"><x-status-badge :status="$registration->status" /></div>
                <p class="mt-2 text-sm text-slate-500">Mendaftar pada {{ $registration->registered_at?->format('d M Y, H:i') }}</p>
            </div>
            <div class="flex gap-3">
                @if ($registration->status !== 'approved')
                    <form method="POST" action="{{ route('admin.registrations.status', $registration) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="approved">
                        <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Terima</button>
                    </form>
                @endif
                @if ($registration->status !== 'rejected')
                    <form method="POST" action="{{ route('admin.registrations.status', $registration) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="rejected">
                        <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">Tolak</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection