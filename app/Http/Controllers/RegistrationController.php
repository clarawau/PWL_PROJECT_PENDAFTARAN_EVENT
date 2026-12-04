<?php
namespace App\Http\Controllers;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class RegistrationController extends Controller
{
    
    //User mendaftar ke sebuah event.
    
    public function store(Event $event)
    {
        $user = auth()->user();
        //ddmin hanya mengelola, tidak ikut mendaftar
        if ($user->role === 'admin') {
            return back()->with('error', 'Admin tidak dapat mendaftar ke event.');
        }
        //logika: kalau dua orang menekan Daftar pada detik yang sama,
        //pengecekan kuota dilakukan satu per satu sehingga kuota tidak bisa terlewati.
        $error = DB::transaction(function () use ($event, $user) {
            $event = Event::whereKey($event->id)->lockForUpdate()->first();
            //tanggal: event harus belum lewat
            if (! $event->date->isFuture()) {
                return 'Event ini sudah lewat, pendaftaran ditutup.';
            }
            //daftar ganda: satu user hanya boleh sekali per event
            if ($event->registrations()->where('user_id', $user->id)->exists()) {
                return 'Kamu sudah terdaftar di event ini.';
            }

            //kuota: jumlah pendaftar harus masih di bawah kuota
            if ($event->registrations()->count() >= $event->quota) {
                return 'Maaf, kuota event ini sudah penuh.';
            }
            //lolos semua pengecekan maka simpan dengan status pending
            $event->registrations()->create([
                'user_id' => $user->id,
                'registered_at' => now(),
                'status' => 'pending',
            ]);
            return null;
        });
        if ($error) {
            return back()->with('error', $error);
        }
        return back()->with('success', 'Pendaftaran ke "' . $event->title . '" berhasil. Menunggu persetujuan admin.');
    }
    
    //riwayat pendaftaran milik user yang sedang login, bisa difilter per status.
     

    public function index(Request $request)
    {
        $status = $request->query('status');
        $registrations = auth()->user()->registrations()
            ->with('event.category')
            ->when(in_array($status, Registration::STATUSES, true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest('registered_at')
            ->paginate(10)
            ->withQueryString();
        return view('registrations.index', compact('registrations', 'status'));
}


//batal daftar: hanya milik sendiri dan hanya yang masih pending.


public function destroy(Registration $registration)
{
    if ((int) $registration->user_id !== (int) auth()->id()) {abort(403);
    }
    if ($registration->status !== 'pending') {
        return back()->with('error', 'Hanya pendaftaran berstatus menunggu yang bisa dibatalkan.');
    }
    $registration->delete();
    return back()->with('success', 'Pendaftaran berhasil dibatalkan.');
    }
}