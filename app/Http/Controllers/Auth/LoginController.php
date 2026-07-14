<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
Use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    // protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    // Menampilkan halaman login
    public function showLoginForm()
    {
        return view('auth.login'); // Sesuaikan dengan nama file blade login kamu
    }

    // Memproses data login
    public function login(Request $request)
    {
        // 1. Validasi inputan user
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            // Custom pesan error bahasa Indonesia
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // 2. Coba login (Ngecek ke database otomatis)
        if (Auth::attempt($credentials)) {
            // Jika sukses, buat ulang session (keamanan)
            $request->session()->regenerate();

            // Redirect ke halaman dashboard atau tujuan setelah login
            return redirect()->intended('/home')
                             ->with('success', 'Selamat datang kembali!');
        }

        // 3. Jika gagal login, kembalikan ke form dengan pesan error
        return back()->withErrors([
            'email' => 'Email atau password yang kamu masukkan salah.',
        ])->onlyInput('email'); // Agar email tidak hilang saat reload
    }

    // Fungsi Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
