<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class FineController extends Controller
{
    private $baseUrl = 'https://library-api-lime.vercel.app/api/fines';

    public function index(Request $request)
    {
        $token = session('token');
        
        $query = http_build_query([
            'page' => $request->page ?? 1,
            'limit' => 20,
            'status' => $request->status
        ]);

        $response = Http::withToken($token)->get("{$this->baseUrl}?{$query}");
        $json = $response->json();
        
        $fines = $json['data']['fines'] ?? [];
        $pagination = $json['pagination'] ?? null;
        
        // Ambil data statistik dari dashboard admin
        $dashRes = Http::withToken($token)->get("https://library-api-lime.vercel.app/api/members/dashboard");
        $dashStats = $dashRes->json()['data']['stats'] ?? [];
        
        $unpaidCount = $dashStats['unpaidFineCount'] ?? 0;
        $totalUnpaidAmount = $dashStats['unpaidFineAmount'] ?? 0;
        
        // Ambil total semua denda untuk menghitung yang lunas
        $totalRes = Http::withToken($token)->get("{$this->baseUrl}?limit=1");
        $totalFines = $totalRes->json()['pagination']['total'] ?? 0;
        $paidCount = max(0, $totalFines - $unpaidCount);

        $stats = [
            'unpaidCount' => $unpaidCount,
            'paidCount' => $paidCount,
            'totalUnpaidAmount' => $totalUnpaidAmount
        ];

        return view('fines.index', compact('fines', 'pagination', 'stats'));
    }

    public function myFines(Request $request)
    {
        $token = session('token');
        
        $query = http_build_query([
            'page'  => $request->page ?? 1,
            'limit' => 50,
            'status' => $request->status
        ]);

        $response = Http::withToken($token)->get("{$this->baseUrl}?{$query}");
        $json = $response->json();
        
        $fines      = $json['data']['fines'] ?? [];
        $pagination = $json['pagination'] ?? null;

        // Hitung ringkasan langsung dari data yang diterima
        $totalCount    = count($fines);
        $paidFines     = array_filter($fines, fn($f) => ($f['status'] ?? '') === 'paid');
        $unpaidFines   = array_filter($fines, fn($f) => ($f['status'] ?? '') === 'unpaid');
        $paidCount     = count($paidFines);
        $unpaidCount   = count($unpaidFines);
        $totalAmount   = array_sum(array_column($fines, 'amount'));
        $paidAmount    = array_sum(array_column(array_values($paidFines), 'amount'));
        $unpaidAmount  = array_sum(array_column(array_values($unpaidFines), 'amount'));

        $memberStats = compact('totalCount', 'paidCount', 'unpaidCount', 'totalAmount', 'paidAmount', 'unpaidAmount');

        return view('fines.my', compact('fines', 'pagination', 'memberStats'));
    }

    public function storeManual(Request $request)
    {
        $request->validate([
            'loanId' => 'required',
            'amount' => 'required|numeric',
            'reason' => 'required',
        ]);

        $loanId = trim($request->loanId);

        // Jika user menginput 'LN-...', kita coba resolve ke MongoDB _id
        if (!preg_match('/^[a-fA-F0-9]{24}$/', $loanId)) {
            $found = false;
            $token = session('token');
            // Cek 5 halaman pertama peminjaman
            for ($page = 1; $page <= 5; $page++) {
                $res = Http::withToken($token)->get("https://library-api-lime.vercel.app/api/loans?page={$page}&limit=50");
                if (!$res->successful()) break;
                
                $loansList = $res->json()['data']['loans'] ?? [];
                if (empty($loansList)) break;

                $match = collect($loansList)->firstWhere('loanCode', $loanId);
                if ($match) {
                    $loanId = $match['_id'] ?? $match['id'];
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                return back()->with('error', "Peminjaman dengan kode '{$request->loanId}' tidak ditemukan. Silakan gunakan tombol Copy ID di menu Peminjaman.");
            }
        }

        $response = Http::withToken(session('token'))->post($this->baseUrl, [
            'loanId' => $loanId,
            'amount' => (float)$request->amount,
            'reason' => $request->reason,
            'notes' => $request->notes ?? ''
        ]);

        $result = $response->json();

        if ($response->successful()) {
            return back()->with('success', 'Denda manual berhasil dibuat.');
        }
        return back()->with('error', $result['message'] ?? 'Gagal membuat denda manual.');
    }

    public function pay(Request $request, $id)
    {
        $request->validate([
            'paymentMethod' => 'required'
        ]);

        $response = Http::withToken(session('token'))->put("{$this->baseUrl}/{$id}/pay", [
            'paymentMethod' => $request->paymentMethod,
            'notes' => $request->notes ?? ''
        ]);

        $result = $response->json();

        if ($response->successful()) {
            return back()->with('success', 'Denda berhasil dibayar.');
        }
        return back()->with('error', $result['message'] ?? 'Gagal memproses pembayaran denda.');
    }
}
