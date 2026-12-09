@extends('layouts.public')

@section('title', $event->title)

@section('content')
<main class="max-w-4xl mx-auto px-4 py-10">
    <a href="{{ route('home') }}" class="text-sm font-medium text-indigo-600 hover:underline">&larr; Kembali ke daftar event</a>

    <article class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- Poster --}}
        @if ($event->poster)
            <img src="{{ asset('storage/'.$event->poster) }}" alt="{{ $event->title }}" class="h-72 w-full object-cover">
        @else
            <div class="h-72 w-full bg-gradient-to-br from-indigo-100 to-violet-200 flex items-center justify-center text-7xl">
                🎓
            </div>
        @endif

        <div class="p-6 sm:p-8">
            <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
                {{ $event->category?->name ?? 'Umum' }}
            </span>

            <h1 class="mt-3 text-2xl sm:text-3xl font-bold leading-snug">{{ $event->title }}</h1>

            <ul class="mt-4 space-y-1 text-sm text-slate-600">
                <li>📅 {{ $event->date->format('d M Y, H:i') }}@if ($event->end_date) – {{ $event->end_date->format('d M Y, H:i') }}@endif</li>
                <li>📍 {{ $event->location }}</li>
            </ul>

            {{-- Kuota --}}
            <div class="mt-6 rounded-xl bg-slate-50 p-4">
                <div class="flex justify-between text-sm text-slate-600">
                    <span>Kuota</span>
                    <span class="font-semibold">{{ $event->quota }} peserta</span>
                </div>
                <div class="mt-1 flex justify-between text-sm text-slate-600">
                    <span>Sisa kuota</span>
                    <span class="font-semibold {{ $sisa === 0 ? 'text-red-600' : 'text-slate-800' }}">{{ $sisa }}</span>
                </div>
            </div>

            {{-- Deskripsi --}}
            <h2 class="mt-8 text-lg font-semibold">Deskripsi</h2>
            <p class="mt-2 whitespace-pre-line text-slate-600 leading-relaxed">{{ $event->description }}</p>

            {{-- Tombol daftar bersyarat (partial yang sudah ada) --}}
            <div class="mt-8 max-w-xs">
                @include('partials.register-button', ['event' => $event])
            </div>
        </div>
    </article>
</main>
@endsection