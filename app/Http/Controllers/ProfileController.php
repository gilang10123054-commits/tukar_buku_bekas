<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Trade;


class ProfileController extends Controller
{
    public function index()
{
    $user = Auth::user();

    $userId = $user->id;

    $totalBooks = $user->books()->count();
    $totalWishlist = $user->wishlist()->count();

    // Hitung swap berhasil sebagai pengaju & sebagai pemilik buku
    $totalSwapSuccess = Trade::where('status', 'diterima')
        ->where(function ($q) use ($userId) {
            $q->where('user_id', $userId) // dia sebagai pengaju
              ->orWhereHas('book', function ($b) use ($userId) {
                    $b->where('user_id', $userId); // dia sebagai pemilik buku target
              });
        })
        ->count();

    return view('user.info_user', compact(
        'user',
        'totalBooks',
        'totalWishlist',
        'totalSwapSuccess'
    ));
}


    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email',
            'region'     => 'nullable|string|max:255',
            'no_phone'     => 'nullable|string|max:255',
            'profile_photo' => 'nullable|image|max:2048',
        ]);

        $user->name        = $request->name;
        $user->email       = $request->email;
        $user->region    = $request->region;
        $user->no_phone    = $request->no_phone;

        if ($request->hasFile('profile_photo')) {

            if ($user->profile_photo_url && Storage::exists(str_replace('/storage/', '', $user->profile_photo_url))) {
                Storage::delete(str_replace('/storage/', '', $user->profile_photo_url));
            }

            $path = $request->file('profile_photo')->store('profile_photos', 'public');
            $user->profile_photo_url = '/storage/' . $path;
        }

        $user->save();

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function editPassword()
    {
        return view('user.update_password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        if (!Hash::check($request->current_password, auth()->user()->password)) {
            return back()->withErrors(['current_password' => 'Password lama salah']);
        }

        auth()->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password berhasil diubah.');
    }

}
