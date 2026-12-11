<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
class RegistrationController extends Controller
{

//Panel admin, untuk filtering terhdapat user dan event, dan status pendaftaran.
//Daftar semua pendaftar: cari nama peserta, filter event, filter status
public function index(Request $request)
{
        $q = trim((string) $request->query('q', ''));
        $eventId = $request->query('event');
        $status = $request->query('status');
        $events = Event::orderBy('title')->get(['id', 'title']);
        $registrations = Registration::with(['user', 'event'])
            ->when($q !== '', function ($query) use ($q) {
                $query->whereHas('user', function ($u) use ($q) {
                    $u->where('name', 'like', '%' . $q . '%');
                });
            })
            ->when($eventId, function ($query, $eventId) {
                $query->where('event_id', $eventId);
            })
            ->when(in_array($status, Registration::STATUSES, true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest('registered_at')
            ->paginate(10)
            ->withQueryString();
        return view('admin.registrations.index', compact('registrations', 'events', 'q', 'eventId', 'status'));
    }
     // Detail satu pendaftar: data peserta dan event yang diikuti
    public function show(Registration $registration)
    {
        $registration->load(['user', 'event.category']);
        return view('admin.registrations.show', compact('registration'));
    }

     //Terima atau Tolak pendaftar. 
    public function updateStatus(Request $request, Registration $registration)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);
        $registration->update($validated);
        $label = $validated['status'] === 'approved' ? 'diterima' : 'ditolak';
        
        return back()->with('success', 'Pendaftaran ' . ($registration->user?->name ?? 'peserta') . ' berhasil ' . $label . '.');
    }
}