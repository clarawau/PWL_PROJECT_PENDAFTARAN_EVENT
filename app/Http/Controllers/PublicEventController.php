<?php

namespace App\Http\Controllers;

use App\Models\Event;

class PublicEventController extends Controller
{
    // Halaman detail event untuk semua role (pengunjung, user, admin)
    public function show(Event $event)
    {
        $event->load('category')->loadCount('registrations');

        $sisa = max($event->quota - $event->registrations_count, 0);

        return view('events.show', compact('event', 'sisa'));
    }
}