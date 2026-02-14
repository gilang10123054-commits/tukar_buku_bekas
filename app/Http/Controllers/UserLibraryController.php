<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserLibraryController extends Controller
{
    public function index()
    {
        // Ambil buku yang diposting user login
        $books = Book::where('user_id', Auth::id())->get();

        return view('user.library', compact('books'));
    }

    public function edit($id)
    {
        $book = Book::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('user.edit_book_me', compact('book'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul'     => 'required',
            'penulis'   => 'required',
            'kondisi'   => 'required',
            'status'    => 'required',
            'deskripsi' => 'required',
            'gambar'    => 'nullable|image|max:2048',
        ]);

        $book = Book::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        // Update field biasa
        $book->judul     = $request->judul;
        $book->penulis   = $request->penulis;
        $book->kondisi   = $request->kondisi;
        $book->status    = $request->status;
        $book->deskripsi = $request->deskripsi;

        // ✔ FIX: Perbaikan upload gambar ( sebelumnya pakai "foto" )
        if ($request->hasFile('gambar')) {

            // Hapus gambar lama
            if ($book->gambar && Storage::disk('public')->exists($book->gambar)) {
                Storage::disk('public')->delete($book->gambar);
            }

            // Upload gambar baru
            $fileName = time() . '_' . $request->gambar->getClientOriginalName();
            $path = $request->gambar->storeAs('books', $fileName, 'public');

            $book->gambar = $path; // Simpan path lengkap (books/filename)
        }

        $book->save();

        return redirect()->route('library')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = Auth::user();
    
        // Ambil buku milik user
        $book = Book::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();
    
        // Hapus gambar bila ada
        if ($book->gambar && Storage::disk('public')->exists($book->gambar)) {
            Storage::disk('public')->delete($book->gambar);
        }
    
        // Hapus buku
        $book->delete();
    
        return redirect()->back()->with('success', 'Buku berhasil dihapus.');
    }

}
