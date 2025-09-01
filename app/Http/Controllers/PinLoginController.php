<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AuthDinas;

class PinLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'pin' => 'required|digits:6',
        ]);

        // cek apakah PIN ada di database
        $pinExists = AuthDinas::where('pin', $request->pin)->exists();

        if ($pinExists) {
            session(['pin_authenticated' => true]);
            return redirect()->route('dinas');
        }

        return back()->withErrors([
            'pin' => 'PIN salah, silakan coba lagi.',
        ]);
    }

    public function logout(Request $request)
    {
        $request->session()->forget('pin_authenticated');
        return redirect()->route('login.pin');
    }
}
