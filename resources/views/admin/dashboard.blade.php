@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <h1 class="text-2xl font-bold">Dashboard Admin</h1>
    <p class="mt-1 text-sm text-slate-500">Selamat datang, {{ auth()->user()->name }}.</p>

    <div class="mt-8 grid gap-6 sm:grid-cols-3">
        <a href="{{ route('admin.events.index') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-md">
            <p class="text-sm font-medium text-slate-500">Total Event</p>
            <p class="mt-2 text-4xl font-bold text-indigo-600">{{ $totalEvents }}</p>
        </a>

        <a href="{{ route('admin.users.index') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-md">
            <p class="text-sm font-medium text-slate-500">Total User</p>
            <p class="mt-2 text-4xl font-bold text-indigo-600">{{ $totalUsers }}</p>
        </a>

        <a href="{{ route('admin.registrations.index') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-md">
            <p class="text-sm font-medium text-slate-500">Total Pendaftaran</p>
            <p class="mt-2 text-4xl font-bold text-indigo-600">{{ $totalRegistrations }}</p>
        </a>
    </div>
@endsection