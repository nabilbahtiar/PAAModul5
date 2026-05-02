<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    private $baseUrl = 'https://library-api-lime.vercel.app/api/auth';

    public function showLogin()
    {
        if (session()->has('token')) return redirect('/dashboard');
        return view('auth.login');
    }

    public function showRegister()
    {
        if (session()->has('token')) return redirect('/dashboard');
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $request->validate(['email' => 'required|email', 'password' => 'required']);

        try {
            $response = Http::post($this->baseUrl . '/login', [
                'email' => $request->email,
                'password' => $request->password
            ]);

            $data = $response->json();

            if ($response->successful() && isset($data['data']['accessToken'])) {
                session([
                    'token' => $data['data']['accessToken'],
                    'user'  => $data['data']['user'],
                    'role'  => $data['data']['user']['role'] ?? 'member'
                ]);
                return redirect('/dashboard')->with('success', 'Selamat datang kembali, ' . $data['data']['user']['name']);
            }

            return back()->with('error', $data['message'] ?? 'Email atau password salah');
        } catch (\Exception $e) {
            return back()->with('error', 'Koneksi ke server API gagal.');
        }
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email',
            'phone' => 'required',
            'password' => 'required|min:6'
        ]);

        try {
            $response = Http::post($this->baseUrl . '/register', [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => $request->password
            ]);

            $data = $response->json();

            if ($response->successful()) {
                return redirect('/login')->with('success', 'Akun berhasil dibuat. Silakan login.');
            }

            return back()->with('error', $data['message'] ?? 'Gagal mendaftar.');
        } catch (\Exception $e) {
            return back()->with('error', 'Koneksi ke server API gagal.');
        }
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'currentPassword' => 'required',
            'newPassword' => 'required|min:6'
        ]);

        $response = Http::withToken(session('token'))->put($this->baseUrl . '/update-password', [
            'currentPassword' => $request->currentPassword,
            'newPassword' => $request->newPassword
        ]);

        $data = $response->json();
        
        if ($response->successful()) {
            return back()->with('success', 'Password berhasil diperbarui.');
        }
        return back()->with('error', $data['message'] ?? 'Gagal memperbarui password.');
    }

    public function logout()
    {
        if(session()->has('token')) {
            Http::withToken(session('token'))->post($this->baseUrl . '/logout');
        }
        session()->flush();
        return redirect('/login')->with('success', 'Anda telah berhasil logout.');
    }
}