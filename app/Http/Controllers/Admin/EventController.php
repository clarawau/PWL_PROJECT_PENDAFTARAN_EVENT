<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Event;
use Carbon\Carbon; // <-- 1. TAMBAHAN IMPORT CARBON
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();

        $events = Event::with('category')
            ->withCount('registrations')
            // pencarian judul (tidak membedakan huruf besar/kecil)
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = '%' . mb_strtolower(trim($request->q)) . '%';
                $query->whereRaw('LOWER(title) LIKE ?', [$keyword]);
            })
            ->when($request->category, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->latest('date')
            ->paginate(10)
            ->withQueryString();

        return view('admin.events.index', compact('events', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.events.create', compact('categories'));
    }

    // <-- 2. PERUBAHAN PADA METHOD STORE (INPUT TANGGAL + JAM & CEK BENTROK)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'event_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'location' => 'required|string|max:255',
            'quota' => 'required|integer|min:1',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'title.required' => 'Judul event wajib diisi.',
            'description.required' => 'Deskripsi event wajib diisi.',
            'event_date.required' => 'Tanggal event wajib diisi.',
            'event_date.after_or_equal' => 'Tanggal event tidak boleh di masa lampau.',
            'start_time.required' => 'Jam mulai wajib diisi.',
            'end_time.required' => 'Jam selesai wajib diisi.',
            'end_time.after' => 'Jam selesai harus lebih akhir dari jam mulai.',
            'location.required' => 'Lokasi event wajib diisi.',
            'quota.required' => 'Kuota wajib diisi.',
            'quota.integer' => 'Kuota harus berupa angka bulat.',
            'quota.min' => 'Kuota minimal 1 peserta.',
            'poster.image' => 'File poster harus berupa gambar.',
            'poster.max' => 'Ukuran poster maksimal 2 MB.',
        ]);

        $startDateTime = Carbon::parse($validated['event_date'] . ' ' . $validated['start_time']);
        $endDateTime = Carbon::parse($validated['event_date'] . ' ' . $validated['end_time']);

        if ($startDateTime->isPast()) {
            return back()->withInput()->withErrors([
                'start_time' => 'Waktu mulai event tidak boleh di masa lampau.',
            ]);
        }

        // Cek jadwal bentrok di tanggal dan lokasi yang sama
        $bentrok = Event::whereDate('date', $startDateTime->toDateString())
            ->whereRaw('LOWER(location) = ?', [strtolower(trim($validated['location']))])
            ->where('date', '<', $endDateTime)
            ->where(function ($q) use ($startDateTime) {
                $q->where('end_date', '>', $startDateTime)
                  ->orWhere(function ($q2) use ($startDateTime) {
                      $q2->whereNull('end_date')
                         ->where('date', '>', $startDateTime->copy()->subHours(2));
                  });
            })
            ->exists();

        if ($bentrok) {
            return back()->withInput()->withErrors([
                'start_time' => 'Jadwal bentrok! Lokasi tersebut sudah dipakai event lain pada jam yang sama.',
            ]);
        }

        $data = [
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'date' => $startDateTime,
            'end_date' => $endDateTime,
            'location' => $validated['location'],
            'quota' => $validated['quota'],
        ];

        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        Event::create($data);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event berhasil ditambahkan.');
    }

    public function show(Event $event)
    {
        $event->load(['category', 'registrations.user'])->loadCount('registrations');

        return view('admin.events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.events.edit', compact('event', 'categories'));
    }

    // <-- 3. PERUBAHAN PADA METHOD UPDATE (INPUT TANGGAL + JAM & CEK BENTROK)
    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'event_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'location' => 'required|string|max:255',
            'quota' => 'required|integer|min:1',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'title.required' => 'Judul event wajib diisi.',
            'description.required' => 'Deskripsi event wajib diisi.',
            'event_date.required' => 'Tanggal event wajib diisi.',
            'event_date.after_or_equal' => 'Tanggal event tidak boleh di masa lampau.',
            'start_time.required' => 'Jam mulai wajib diisi.',
            'end_time.required' => 'Jam selesai wajib diisi.',
            'end_time.after' => 'Jam selesai harus lebih akhir dari jam mulai.',
            'location.required' => 'Lokasi event wajib diisi.',
            'quota.required' => 'Kuota wajib diisi.',
            'quota.integer' => 'Kuota harus berupa angka bulat.',
            'quota.min' => 'Kuota minimal 1 peserta.',
            'poster.image' => 'File poster harus berupa gambar.',
            'poster.max' => 'Ukuran poster maksimal 2 MB.',
        ]);

        $startDateTime = Carbon::parse($validated['event_date'] . ' ' . $validated['start_time']);
        $endDateTime = Carbon::parse($validated['event_date'] . ' ' . $validated['end_time']);

        if ($startDateTime->isPast()) {
            return back()->withInput()->withErrors([
                'start_time' => 'Waktu mulai event tidak boleh di masa lampau.',
            ]);
        }

        // Cek jadwal bentrok (kecuali event yang sedang diedit)
        $bentrok = Event::where('id', '!=', $event->id)
            ->whereDate('date', $startDateTime->toDateString())
            ->whereRaw('LOWER(location) = ?', [strtolower(trim($validated['location']))])
            ->where('date', '<', $endDateTime)
            ->where(function ($q) use ($startDateTime) {
                $q->where('end_date', '>', $startDateTime)
                  ->orWhere(function ($q2) use ($startDateTime) {
                      $q2->whereNull('end_date')
                         ->where('date', '>', $startDateTime->copy()->subHours(2));
                  });
            })
            ->exists();

        if ($bentrok) {
            return back()->withInput()->withErrors([
                'start_time' => 'Jadwal bentrok! Lokasi tersebut sudah dipakai event lain pada jam yang sama.',
            ]);
        }

        $data = [
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'date' => $startDateTime,
            'end_date' => $endDateTime,
            'location' => $validated['location'],
            'quota' => $validated['quota'],
        ];

        if ($request->hasFile('poster')) {
            if ($event->poster && Storage::disk('public')->exists($event->poster)) {
                Storage::disk('public')->delete($event->poster);
            }
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        $event->update($data);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event berhasil diperbarui.');
    }

    public function destroy(Event $event)
    {
        if ($event->poster && Storage::disk('public')->exists($event->poster)) {
            Storage::disk('public')->delete($event->poster);
        }

        $event->delete();

        return redirect()->route('admin.events.index')
            ->with('success', 'Event berhasil dihapus.');
    }
}