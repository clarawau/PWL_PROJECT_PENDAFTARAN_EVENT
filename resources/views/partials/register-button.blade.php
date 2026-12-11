@php
    $terdaftar = $event->registrations_count ?? $event->registrations()
->count();
    $penuh = $terdaftar >= $event->quota;
    $lewat = $event->date->isPast();
    $sudahDaftar = auth()->check()
        && $event->registrations()->where('user_id', auth()->id())->exists();
    
        $aktif = 'block w-full rounded-lg bg-indigo-600 py-2.5 text-center text-sm font-semibold text-white hover:bg-indigo-700';
    $nonaktif = 'block w-full cursor-not-allowed rounded-lg bg-slate-200 py-2.5 text-center text-sm font-semibold text-slate-500';
@endphp

@guest
    <a href="{{ route('login') }}" class="{{ $aktif }}">Masuk untuk daftar event</a>
@else
    @if (auth()->user()->role === 'admin')
        <span class="{{ $nonaktif }}">Admin tidak dapat mendaftar</span>
    @elseif ($sudahDaftar)
    <a href="{{ route('my.registrations') }}" class="block w-full rounded-lg bg-emerald-50 py-2.5 text-center text-sm font-semibold text-emerald-700 hover:bg-emerald-100">Sudah terdaftar &check; Lihat status</a>
    @elseif ($lewat)
    <span class="{{ $nonaktif }}">Event sudah lewat</span>
    @elseif ($penuh)
    <span class="{{ $nonaktif }}">Kuota penuh</span>
    @else
        <form method="POST" action="{{ route('events.register', $event) }}"
      onsubmit="return confirm('Yakin mau daftar event {{ addslashes($event->title) }}?')">
        @csrf
        <button type="submit" class="{{ $aktif }}">Daftar Sekarang</button>
        </form>
    @endif
@endguest