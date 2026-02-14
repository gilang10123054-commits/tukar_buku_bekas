<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function add($book_id)
    {
        Wishlist::firstOrCreate([
            'user_id' => Auth::id(),
            'book_id' => $book_id,
        ]);

        return back()->with('success', 'Buku berhasil ditambahkan ke wishlist!');
    }

    public function remove($id)
    {
        Wishlist::where('id', $id)
            ->where('user_id', Auth::id())
            ->delete();

        return back()->with('success', 'Wishlist dihapus!');
    }
}
