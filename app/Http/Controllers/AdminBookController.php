<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\Storage;

class AdminBookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with('user');

        // Filter search (Judul / Penulis)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('penulis', 'like', "%{$search}%");
            });
        }

        // Filter Kategori
        if ($request->has('kategori') && $request->kategori != 'Semua Kategori') {
            $query->where('kategori', $request->kategori);
        }

        $books = $query->latest()->paginate(10);
        $kategoris = Book::select('kategori')->distinct()->get();

        return view('admin.admin_books', compact('books', 'kategoris'));
    }

    public function destroy($id)
    {
        $book = Book::findOrFail($id);

        if ($book->gambar) {
            Storage::disk('public')->delete($book->gambar);
        }

        $book->delete();

        return redirect()->route('admin_books')->with('success', 'Buku berhasil dihapus!');
    }
}

