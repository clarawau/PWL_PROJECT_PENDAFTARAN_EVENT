<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // Validasi pencarian dan kategori
        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        // Kata kunci pencarian
        $keyword = trim($request->input('q', ''));

        // Mengambil data event
        $events = Event::with('category')
            ->withCount('registrations')

            // Pencarian berdasarkan judul atau lokasi
            ->when($keyword !== '', function ($query) use ($keyword) {
                $query->where(function ($search) use ($keyword) {
                    $search->where('title', 'like', "%{$keyword}%")
                        ->orWhere('location', 'like', "%{$keyword}%");
                });
            })

            // Filter berdasarkan kategori
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category_id', $request->input('category'));
            })

            // Urutkan berdasarkan tanggal event
            ->orderBy('date', 'asc')

            // Pagination
            ->paginate(9)
            ->withQueryString();

        // Mengambil semua kategori
        $categories = Category::orderBy('name', 'asc')->get();

        return view('home', compact(
            'events',
            'categories',
            'keyword'
        ));
    }
}
