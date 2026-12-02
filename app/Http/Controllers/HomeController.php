<?php

namespace App\Http\Controllers;

use App\Models\Event;

class HomeController extends Controller
{
    public function index()
    {
        $events = Event::with('category')
            ->withCount('registrations')
            ->where('date', '>=', now())
            ->orderBy('date')
            ->paginate(9);

        return view('home', compact('events'));
    }
}