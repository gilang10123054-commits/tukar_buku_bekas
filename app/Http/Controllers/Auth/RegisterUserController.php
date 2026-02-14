<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterUserController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register_user');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'region'   => 'nullable|string|max:255',
        ]);

        // Create user
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'region'   => $request->region,
            'profile_photo_url' => null,
        ]);

        // Auto login after register
        Auth::login($user);

        return redirect()->route('user.home')
                 ->with('success', 'Registration successful! Welcome ' . $user->name);

    }
}
