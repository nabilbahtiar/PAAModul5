<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ReviewController extends Controller
{
    private $baseUrl = 'https://library-api-lime.vercel.app/api/reviews';

    public function store(Request $request)
    {
        $request->validate([
            'bookId' => 'required',
            'rating' => 'required|numeric|min:1|max:5',
            'comment' => 'required|min:5'
        ]);

        $response = Http::withToken(session('token'))->post($this->baseUrl, [
            'bookId' => $request->bookId,
            'rating' => (int)$request->rating,
            'comment' => $request->comment
        ]);

        $result = $response->json();

        if ($response->successful()) {
            return back()->with('success', 'Ulasan berhasil ditambahkan.');
        }
        return back()->with('error', $result['message'] ?? 'Gagal menambahkan ulasan. (Mungkin Anda belum pernah meminjam buku ini)');
    }

    public function destroy($id)
    {
        $response = Http::withToken(session('token'))->delete("{$this->baseUrl}/{$id}");
        $result = $response->json();

        if ($response->successful()) {
            return back()->with('success', 'Ulasan berhasil dihapus.');
        }
        return back()->with('error', $result['message'] ?? 'Gagal menghapus ulasan.');
    }
}
