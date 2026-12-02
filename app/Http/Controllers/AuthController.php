<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'name'     => 'required|string',
            'password' => 'required|string',
        ]);

        // Login memakai name + password (tidak ada email)
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('servis.index'));
        }

        return back()->withErrors(['name' => 'Nama atau password salah.'])->onlyInput('name');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100|unique:users,name',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'password' => Hash::make($data['password']), // password WAJIB di-hash
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('servis.index');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}