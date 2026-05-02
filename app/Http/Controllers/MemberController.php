<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MemberController extends Controller
{
    private $baseUrl = 'https://library-api-lime.vercel.app/api/members';

    public function index(Request $request)
    {
        $token = session('token');
        
        $query = http_build_query([
            'page' => $request->page ?? 1,
            'limit' => 20,
            'search' => $request->search,
            'isActive' => $request->isActive
        ]);

        $response = Http::withToken($token)->get("{$this->baseUrl}?{$query}");
        $json = $response->json();
        
        $members = $json['data']['members'] ?? [];
        $pagination = $json['pagination'] ?? null;

        return view('members.index', compact('members', 'pagination'));
    }

    public function show($id)
    {
        $token = session('token');
        $response = Http::withToken($token)->get("{$this->baseUrl}/{$id}");
        
        if (!$response->successful()) {
            return redirect('/members')->with('error', 'Anggota tidak ditemukan.');
        }

        $data = $response->json()['data'] ?? [];
        $member = $data['member'] ?? null;
        $stats = $data['stats'] ?? [];

        // Fetch active loans for this member
        $loansRes = Http::withToken($token)->get("https://library-api-lime.vercel.app/api/loans?memberId={$id}&status=borrowed&limit=10");
        $activeLoans = $loansRes->json()['data']['loans'] ?? [];

        // Fetch overdue too
        $overdueRes = Http::withToken($token)->get("https://library-api-lime.vercel.app/api/loans?memberId={$id}&status=overdue&limit=10");
        $overdueLoans = $overdueRes->json()['data']['loans'] ?? [];
        
        // Merge active + overdue
        $allActiveLoans = array_merge($activeLoans, $overdueLoans);

        // Fetch unpaid fines - API doesn't support memberId filter, so we filter manually
        $finesRes = Http::withToken($token)->get("https://library-api-lime.vercel.app/api/fines?status=unpaid&limit=100");
        $allFines = $finesRes->json()['data']['fines'] ?? [];
        $unpaidFines = array_values(array_filter($allFines, function($fine) use ($id) {
            return ($fine['member']['_id'] ?? '') === $id;
        }));

        // Override stats with fetched data so view has consistent structure
        $stats['activeLoans'] = $allActiveLoans;
        $stats['unpaidFines'] = $unpaidFines;

        return view('members.show', compact('member', 'stats'));
    }

    public function updateStatus(Request $request, $id)
    {
        $response = Http::withToken(session('token'))->put("{$this->baseUrl}/{$id}", [
            'isActive' => $request->isActive == '1',
            'maxBorrowLimit' => (int)$request->maxBorrowLimit
        ]);

        $result = $response->json();

        if ($response->successful()) {
            return back()->with('success', 'Status anggota berhasil diperbarui.');
        }
        return back()->with('error', $result['message'] ?? 'Gagal memperbarui status anggota.');
    }

    public function profile()
    {
        $token = session('token');
        $response = Http::withToken($token)->get("https://library-api-lime.vercel.app/api/auth/me");
        $user = $response->json()['data']['user'] ?? session('user');

        return view('profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $response = Http::withToken(session('token'))->put("{$this->baseUrl}/profile", [
            'name' => $request->name,
            'phone' => $request->phone ?? '',
            'address' => $request->address ?? ''
        ]);

        $result = $response->json();

        if ($response->successful()) {
            // Update session data
            $user = session('user');
            $user['name'] = $request->name;
            $user['phone'] = $request->phone;
            $user['address'] = $request->address;
            session(['user' => $user]);

            return back()->with('success', 'Profil berhasil diperbarui.');
        }
        return back()->with('error', $result['message'] ?? 'Gagal memperbarui profil.');
    }
}
