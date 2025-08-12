<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
    // Register hoga user yaha se 
    public function register(Request $request)
    {
        // Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:6|confirmed',
        ]);

        // User create with hashed password
        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Redirect after success
        return redirect()->back()->with('success', 'User registered successfully!');
    }


    // login wala yaha se start he 

public function login(Request $request)
{
    // 1. Validation lagao
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        return redirect()->intended('dashboard')->with('success', 'Login successful!');
    }

    // Agar credentials galat hain to
    return back()->withErrors([
        'email' => 'Invalid email or password.',
    ])->withInput($request->only('email'));
}

}
