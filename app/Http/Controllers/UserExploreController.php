<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class UserExploreController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with('user');

        // Filter kategori
        if ($request->kategori) {
            $query->where('kategori', $request->kategori);
        }

        // Filter kota
        if ($request->kota) {
            $query->where('kota', $request->kota);
        }

        // Search (judul & penulis)
        if ($request->filled('search')) {
            $search = strtolower($request->search);

            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(judul) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(penulis) LIKE ?', ["%{$search}%"]);
            });
        }

        // Hanya tampilkan buku berstatus 'tersedia'
        $query->where('status', 'tersedia');

        // Order by terbaru & pagination
        $books = $query->latest()->paginate(12);

        return view('user.explore', compact('books'));
    }
}
