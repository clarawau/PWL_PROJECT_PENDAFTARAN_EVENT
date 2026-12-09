<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $events = Event::with('category')
            ->withCount('registrations')
            ->where('date', '>=', now())
            // pencarian: judul atau lokasi (tidak membedakan huruf besar/kecil)
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = '%' . mb_strtolower(trim($request->q)) . '%';
                $query->where(function ($sub) use ($keyword) {
                    $sub->whereRaw('LOWER(title) LIKE ?', [$keyword])
                        ->orWhereRaw('LOWER(location) LIKE ?', [$keyword]);
                });
            })
            // filter kategori
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category_id', $request->category);
            })
            ->orderBy('date')
            ->paginate(9)
            ->withQueryString(); // supaya pagination tidak menghapus q dan category

        $categories = Category::orderBy('name')->get();

        return view('home', compact('events', 'categories'));
    }
}