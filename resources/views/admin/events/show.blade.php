@extends('layouts.admin')

@section('title', 'Detail Event')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex flex-wrap justify-between items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Detail Event</h1>
            <p class="text-sm text-slate-500">Informasi lengkap event dan jumlah pendaftar saat ini.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.events.edit', $event) }}"
               class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700">
                Edit
            </a>
            <a href="{{ route('admin.events.index') }}"
               class="px-4 py-2 bg-slate-100 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-200">
                Kembali
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-6">
        @if ($event->poster)
            <div>
                <img src="{{ asset('storage/' . $event->poster) }}" alt="{{ $event->title }}"
                     class="w-full max-h-96 object-cover rounded-xl border border-slate-200">
            </div>
        @endif

        <div class="border-b border-slate-200 pb-4">
            <span class="px-2.5 py-1 text-xs font-semibold bg-indigo-50 text-indigo-700 rounded-md">
                {{ $event->category->name ?? '-' }}
            </span>
            <h2 class="mt-2 text-2xl font-bold text-slate-900">{{ $event->title }}</h2>
        </div>

        <div class="p-4 bg-slate-50 rounded-xl border border-slate-100">
    <div class="text-slate-500">Tanggal & Waktu</div>
    <div class="font-semibold text-slate-900 mt-1">
        {{ $event->date->format('d F Y') }}<br>
        <span class="text-xs font-normal text-slate-600">
            {{ $event->date->format('H:i') }}{{ $event->end_date ? ' - ' . $event->end_date->format('H:i') : '' }} WIB
        </span>
    </div>
</div>
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-100">
                <div class="text-slate-500">Lokasi</div>
                <div class="font-semibold text-slate-900 mt-1">{{ $event->location }}</div>
            </div>
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-100">
                <div class="text-slate-500">Jumlah Pendaftar / Kuota</div>
                <div class="font-semibold text-slate-900 mt-1">
                    {{ $event->registrations_count }} / {{ $event->quota }} peserta
                </div>
            </div>
        </div>

        <div>
            <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Deskripsi</h3>
            <p class="mt-2 text-slate-700 whitespace-pre-line leading-relaxed">{{ $event->description }}</p>
        </div>
    </div>
</div>
@endsection