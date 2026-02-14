<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trade;

class AdminSwapController extends Controller
{
    public function index(Request $request)
    {
        $query = Trade::with(['user', 'book.user', 'userBook']);

         // Filter Status
         if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $trades = $query->latest()->paginate(10);

        return view('admin.admin_swaps', compact('trades'));
    }

    public function destroy($id)
    {
        $trade = Trade::findOrFail($id);
        $trade->delete();

        return redirect()->route('admin_swaps')->with('success', 'Transaksi berhasil dihapus!');
    }
}

