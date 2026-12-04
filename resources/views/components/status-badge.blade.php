@props(['status'])

@php
    $map = [
        'pending'  => ['Menunggu', 'bg-amber-100 text-amber-700'],
        'approved' => ['Diterima', 'bg-emerald-100 text-emerald-700'],
        'rejected' => ['Ditolak',  'bg-red-100 text-red-700'],
    ];
    [$label, $class] = $map[$status] ?? [ucfirst($status), 'bg-slate-100 
    text-slate-600'];
@endphp

<span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold {{$class }}">{{ $label }}</span>