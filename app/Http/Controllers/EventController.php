<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\View\View;

class EventController extends Controller
{
    public function show(Event $event): View
    {
        // Mengambil kategori dan jumlah pendaftar
        $event->load('category')
              ->loadCount('registrations');

        // Menghitung sisa kuota
        $sisaKuota = max(
            (int) $event->quota -
            (int) $event->registrations_count,
            0
        );

        return view('events.show', compact(
            'event',
            'sisaKuota'
        ));
    }
}
