<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Chat;
use App\Models\ChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str; // tambahkan di atas


class BookController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'gambar' => 'image|mimes:jpg,jpeg,png|max:2048',
            'judul' => 'required',
            'penulis' => 'required',
            'kota' => 'required',
            'kategori' => 'required',
            'kondisi' => 'required',
            'jumlah' => 'required|integer|min:1',
            'tipe' => 'required',
            'deskripsi' => 'required',
        ]);

        $gambarPath = null;

        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('books', 'public');
        }

        Book::create([
            'user_id' => Auth::id(),
            'gambar' => $gambarPath,
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'kota' => $request->kota,
            'kategori' => $request->kategori,
            'kondisi' => $request->kondisi,
            'jumlah' => $request->jumlah,
            'tipe' => $request->tipe,
            'deskripsi' => $request->deskripsi,
            'status' => 'tersedia',
        ]);

        return redirect()->back()->with('success', 'Buku berhasil diupload!');
    }

    public function index()
    {
        $books = Book::with('user')->latest()->get();
        return view('user.jelajahi', compact('books'));
    }

    public function show($id)
    {
        $book = Book::findOrFail($id);

        // Semua buku milik user login
        $userBooks = Book::where('user_id', auth()->id())->get();

        // Ambil chat yg sudah ada atau buat baru
        $chat = Chat::where(function($q) use ($book) {
                    $q->where('user_id', auth()->id())
                      ->where('receiver_id', $book->user_id);
                })
                ->orWhere(function($q) use ($book) {
                    $q->where('user_id', $book->user_id)
                      ->where('receiver_id', auth()->id());
                })
                ->first();

        if (!$chat && $book->user_id != auth()->id()) {
            $chat = Chat::create([
                'user_id' => auth()->id(),
                'receiver_id' => $book->user_id,
                'room_code' => Str::uuid(),
            ]);
        }

        // Ambil pesan chat + tambahkan iso_time
        $messages = $chat
            ? ChatMessage::where('chat_id', $chat->id)
                ->orderBy('created_at')
                ->get()
                ->map(function ($msg) {

                    // Tambahkan waktu format ISO untuk JavaScript
                    $msg->iso_time = $msg->created_at->toISOString();

                    return $msg;
                })
            : collect();

        return view('user.detail_book', [
            'book' => $book,
            'chat' => $chat,
            'messages' => $messages,
            'userBooks' => $userBooks,
        ]);
    }


    public function detailBookMe($id)
    {
        $book = Book::findOrFail($id);
        return view('user.detail_book_me', compact('book'));
    }

    public function editBookMe($id)
    {
        $book = Book::findOrFail($id);
        return view('user.edit_book_me', compact('book'));
    }


}
