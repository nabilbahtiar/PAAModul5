<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index()
    {
        $token = session('token');
        $role = session('role');

        if ($role === 'admin') {
            $response = Http::withToken($token)->get('https://library-api-lime.vercel.app/api/members/dashboard');
            $data = $response->json()['data'] ?? [];
            return view('dashboard_admin', compact('data'));
        } else {
            // Member Dashboard
            $meRes = Http::withToken($token)->get('https://library-api-lime.vercel.app/api/auth/me');
            $user = $meRes->json()['data']['user'] ?? session('user');
            
            $loanRes = Http::withToken($token)->get('https://library-api-lime.vercel.app/api/loans/history?limit=5');
            $recentLoans = $loanRes->json()['data']['loans'] ?? [];

            return view('dashboard_member', compact('user', 'recentLoans'));
        }
    }
}