<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trade;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TradeController extends Controller
{
    /**
     * Submit pengajuan penukaran buku
     */
    public function submit(Request $request, Book $book)
    {
        $request->validate([
            'buku_pengguna' => 'required|exists:books,id',
            'pesan' => 'nullable|string|max:1000',
            'lokasi' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'konfirmasi' => 'accepted', // wajib dicentang
        ]);

        Trade::create([
            'book_id' => $book->id,                // buku target
            'user_id' => Auth::id(),               // user yang mengajukan
            'user_book_id' => $request->buku_pengguna, // buku milik user
            'pesan' => $request->pesan,
            'lokasi' => $request->lokasi,
            'jumlah' => $request->jumlah,
            'konfirmasi' => true,
            'status' => 'pending',                 // default menunggu konfirmasi
        ]);

        return redirect()->route('trade.history')->with('success', 'Pengajuan penukaran berhasil dikirim!');
    }

    /**
     * Riwayat pengajuan penukaran user yang login
     */
    public function history()
    {
        $userId = Auth::id();

        $trades = Trade::with(['book.user', 'userBook'])
            ->where('user_id', $userId) // sebagai pengaju
            ->orWhereHas('book', function ($query) use ($userId) { // sebagai pemilik buku
                $query->where('user_id', $userId);
            })
            ->latest()
            ->get();

        return view('user.history', compact('trades'));
    }

    /**
     * Detail pengajuan penukaran
     */
    public function showDetail(Trade $trade)
    {
        if ($trade->user_id !== Auth::id() && $trade->book->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak');
        }

        $trade->load(['book.user', 'userBook']);
        return view('user.detail_history', compact('trade'));
    }


    /**
     * Opsional: method untuk admin atau pemilik buku target
     * untuk approve / reject pengajuan
     */
    public function updateStatus(Request $request, $id)
    {
        $trade = Trade::findOrFail($id);

        // Update status permintaan
        $trade->status = $request->status;
        $trade->save();

        if ($request->status === 'diterima') {
            DB::transaction(function () use ($trade) {
                $jumlahTrade = $trade->jumlah ?? 1;

                // Buku pemilik
                $bookOwner = \App\Models\Book::find($trade->book_id);
                if ($bookOwner) {
                    if ($bookOwner->jumlah >= $jumlahTrade) {
                        $bookOwner->jumlah -= $jumlahTrade;
                    } else {
                         // Fallback if stock is insufficient, though validation should handle this
                         $bookOwner->jumlah = 0;
                    }

                    if ($bookOwner->jumlah <= 0) {
                        $bookOwner->jumlah = 0;
                        $bookOwner->status = 'tidak tersedia';
                    }
                    $bookOwner->save();
                }

                // Buku milik pengaju
                $bookPengaju = \App\Models\Book::find($trade->user_book_id);
                if ($bookPengaju) {
                    if ($bookPengaju->jumlah >= $jumlahTrade) {
                        $bookPengaju->jumlah -= $jumlahTrade;
                    } else {
                        $bookPengaju->jumlah = 0;
                    }

                    if ($bookPengaju->jumlah <= 0) {
                        $bookPengaju->jumlah = 0;
                        $bookPengaju->status = 'tidak tersedia';
                    }
                    $bookPengaju->save();
                }
            });
        }

        return back()->with('success', 'Status berhasil diperbarui');
    }






    public function order()
    {
        // Ambil semua Trade di mana saya adalah pemilik buku (book.user_id)
        $requests = Trade::with(['book.user', 'userBook'])
            ->whereHas('book', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->latest()
            ->get();

        return view('user.order', compact('requests'));
    }

}
