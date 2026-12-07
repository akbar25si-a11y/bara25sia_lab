<?php

namespace App\Http\Controllers;

use App\Models\User;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard.index');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            session(['last_login' => now()]);

            return redirect()->intended(route('dashboard.index'))
                ->with('success', 'Login berhasil!');
        }

        return back()
            ->withErrors(['email' => 'Email atau password salah'])
            ->onlyInput('email');
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }


    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')
                               ->setHttpClient(new Client(['verify'=>false]))
                               ->stateless()
                               ->user();
        $email_user = $googleUser->email;
        //dd($email_user);

        /** Kode untuk autentikasi dan redirect */


        // Cari user berdasarkan email
        $user = User::where('email',$email_user)->first();

        // Jika ada -> redirect ke dashboard
        if ($user) {

            Auth::login($user);

            // Data tambahan ini terpisah dari status autentikasi
            session(['last_login' => now()]);

            return redirect()->route('dashboard.index')
                ->with('success', 'Login berhasil!');
        }

        return redirect()->route('login')
            ->withErrors(['email ' . $email_user . ' Email tidak terdaftar']);

        /** Kode untuk autentikasi dan redirect */
    }
}
