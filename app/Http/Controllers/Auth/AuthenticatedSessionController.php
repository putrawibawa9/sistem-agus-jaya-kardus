<?php

namespace App\Http\Controllers\Auth;

use App\Models\Staff;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\Auth\LoginRequest;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login-admin');
    }
    public function createPegawai(): View
    {
        return view('auth.login-pegawai');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard.index', absolute: false));
    }

    public function storePegawai(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    // Cari data staff berdasarkan email
    $staff = Staff::where('email', $request->email)->first();

    // Cek jika user ditemukan dan password cocok
    if ($staff && Hash::check($request->password, $staff->password)) {
        // Simpan data ke session manual (tanpa guard)
        session([
            'is_pegawai' => true,
            'staff_id' => $staff->id,
            'staff_name' => $staff->name,
            'staff_email' => $staff->email,
        ]);

        // Redirect ke dashboard pegawai
        return redirect()->route('dashboard.index')->with('success', 'Berhasil login sebagai pegawai.');
    }

    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ]);
}

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
