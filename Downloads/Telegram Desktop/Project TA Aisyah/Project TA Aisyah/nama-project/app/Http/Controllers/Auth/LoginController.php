<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditTrail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showForm()
    {
        return view('frontend.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember');

        // Catat percobaan autologin
        AuditTrail::create([
            'user_id'    => null,
            'action'     => 'autologin',
            'script'     => $request->path(),
            'table_name' => '',
            'record_id'  => null,
            'field'      => '',
            'description'=> 'Percobaan login: '.$request->email,
        ]);

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // Catat login berhasil
            AuditTrail::create([
                'user_id'    => Auth::id(),
                'action'     => 'login',
                'script'     => $request->path(),
                'table_name' => '',
                'record_id'  => Auth::id(),
                'field'      => '',
                'description'=> 'Login berhasil: '.Auth::user()->name,
            ]);

            return redirect()->intended(route('portofolio'))
                ->with('success', 'Selamat datang, ' . Auth::user()->name . '!');
        }

        return back()
            ->withErrors(['email' => 'Email atau password tidak cocok.'])
            ->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            AuditTrail::create([
                'user_id'    => Auth::id(),
                'action'     => 'logout',
                'script'     => $request->path(),
                'table_name' => '',
                'record_id'  => Auth::id(),
                'field'      => '',
                'description'=> 'Logout: '.Auth::user()->name,
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('portofolio')->with('success', 'Berhasil keluar.');
    }
}
