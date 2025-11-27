<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Login;

class LoginController extends Controller
{
    // Menampilkan form login
    public function showLogin()
    {
        return view('login'); // Ganti dengan view login kamu
    }

    // Metode untuk login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Login::attempt(['email' => $request->email, 'password' => $request->password])) {
            return redirect()->intended('dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password salah']);
    }
}
