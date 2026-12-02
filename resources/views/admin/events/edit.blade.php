@extends('layouts.admin')

@section('title', 'Edit Event')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Edit Event</h1>
        <p class="text-sm text-slate-500">Perbarui detail event, jadwal, atau ganti poster.</p>
    </div>

    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
        <form method="POST" action="{{ route('admin.events.update', $event) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="category_id" class="block text-sm font-medium text-slate-700 mb-1">Kategori *</label>
                <select id="category_id" name="category_id"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $event->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="title" class="block text-sm font-medium text-slate-700 mb-1">Judul Event *</label>
                <input type="text" id="title" name="title" value="{{ old('title', $event->title) }}"
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                @error('title')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Deskripsi *</label>
                <textarea id="description" name="description" rows="4"
                          class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('description', $event->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- PERUBAHAN: Pecah menjadi Tanggal Event, Jam Mulai, dan Jam Selesai -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="event_date" class="block text-sm font-medium text-slate-700 mb-1">Tanggal Event *</label>
                    <input type="date" id="event_date" name="event_date"
                           value="{{ old('event_date', $event->date->format('Y-m-d')) }}"
                           class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    @error('event_date')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="start_time" class="block text-sm font-medium text-slate-700 mb-1">Jam Mulai *</label>
                    <input type="time" id="start_time" name="start_time"
                           value="{{ old('start_time', $event->date->format('H:i')) }}"
                           class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    @error('start_time')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="end_time" class="block text-sm font-medium text-slate-700 mb-1">Jam Selesai *</label>
                    <input type="time" id="end_time" name="end_time"
                           value="{{ old('end_time', $event->end_date ? $event->end_date->format('H:i') : $event->date->copy()->addHours(2)->format('H:i')) }}"
                           class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    @error('end_time')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- PERUBAHAN: Lokasi dan Kuota disejajarkan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="location" class="block text-sm font-medium text-slate-700 mb-1">Lokasi *</label>
                    <input type="text" id="location" name="location" value="{{ old('location', $event->location) }}"
                           class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    @error('location')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="quota" class="block text-sm font-medium text-slate-700 mb-1">Kuota Peserta *</label>
                    <input type="number" id="quota" name="quota" min="1" value="{{ old('quota', $event->quota) }}"
                           class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    @error('quota')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="poster" class="block text-sm font-medium text-slate-700 mb-1">Poster Event (Gambar, maks. 2 MB)</label>
                @if ($event->poster)
                    <div class="my-2">
                        <img src="{{ asset('storage/' . $event->poster) }}" alt="Poster saat ini" class="h-32 rounded-lg border border-slate-200">
                        <p class="text-xs text-slate-500 mt-1">Biarkan kosong jika tidak ingin mengganti poster.</p>
                    </div>
                @endif
                <input type="file" id="poster" name="poster" accept="image/*"
                       class="block w-full text-sm text-slate-600">
                @error('poster')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-2 pt-3">
                <a href="{{ route('admin.events.index') }}"
                   class="px-4 py-2 bg-slate-100 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-200">
                    Batal
                </a>
                <button type="submit"
                        class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700">
                    Update Event
                </button>
            </div>
        </form>
    </div>
</div>
@endsection