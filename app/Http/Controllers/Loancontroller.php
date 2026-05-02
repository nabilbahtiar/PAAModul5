<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class LoanController extends Controller
{
    private $baseUrl = 'https://library-api-lime.vercel.app/api/loans';

    public function index(Request $request)
    {
        $token = session('token');
        
        $query = http_build_query([
            'page' => $request->page ?? 1,
            'limit' => 20,
            'status' => $request->status,
            'memberId' => $request->memberId
        ]);

        $response = Http::withToken($token)->get("{$this->baseUrl}?{$query}");
        $json = $response->json();
        
        $loans = $json['data']['loans'] ?? [];
        $pagination = $json['pagination'] ?? null;

        return view('loans.index', compact('loans', 'pagination'));
    }

    public function history(Request $request)
    {
        $token = session('token');
        $userId = session('user._id') ?? (session('user')['_id'] ?? null);

        $query = http_build_query([
            'page'  => $request->page ?? 1,
            'limit' => 15
        ]);

        $response = Http::withToken($token)->get("{$this->baseUrl}/history?{$query}");
        $json = $response->json();

        $loans      = $json['data']['loans'] ?? [];
        $pagination = $json['pagination'] ?? null;

        // Fetch semua review user ini untuk dicek per buku
        $reviewsRes = Http::withToken($token)->get('https://library-api-lime.vercel.app/api/reviews?limit=200');
        $allReviews = $reviewsRes->json()['data']['reviews'] ?? [];

        // Buat map bookId => review (hanya milik user ini)
        $myReviewsByBookId = [];
        foreach ($allReviews as $review) {
            $reviewMemberId = $review['member']['_id'] ?? null;
            if ($userId && $reviewMemberId === $userId) {
                $bookId = $review['book']['_id'] ?? null;
                if ($bookId) {
                    $myReviewsByBookId[$bookId] = $review;
                }
            }
        }

        return view('loans.history', compact('loans', 'pagination', 'myReviewsByBookId'));
    }

    public function borrow(Request $request)
    {
        $request->validate(['bookId' => 'required']);

        $response = Http::withToken(session('token'))->post("{$this->baseUrl}/borrow", [
            'bookId' => $request->bookId,
            'notes' => $request->notes ?? ''
        ]);
        $result = $response->json();

        if ($response->successful()) {
            return back()->with('success', 'Buku berhasil dipinjam. Batas waktu 14 hari.');
        }
        return back()->with('error', $result['message'] ?? 'Gagal meminjam buku. (Mungkin stok habis atau batas pinjam tercapai)');
    }

    public function returnBook($id)
    {
        $response = Http::withToken(session('token'))->put("{$this->baseUrl}/{$id}/return");
        $result = $response->json();

        if ($response->successful()) {
            $msg = 'Buku berhasil dikembalikan.';
            if (isset($result['data']['loan']['fineAmount']) && $result['data']['loan']['fineAmount'] > 0) {
                $msg .= ' PERHATIAN: Denda keterlambatan telah ditambahkan (Rp ' . number_format($result['data']['loan']['fineAmount'], 0, ',', '.') . ').';
            }
            return back()->with('success', $msg);
        }
        return back()->with('error', $result['message'] ?? 'Gagal memproses pengembalian.');
    }
}