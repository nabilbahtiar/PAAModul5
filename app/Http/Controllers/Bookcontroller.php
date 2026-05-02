<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BookController extends Controller
{
    private $baseUrl = 'https://library-api-lime.vercel.app/api/books';

    public function index(Request $request)
    {
        $token = session('token');
        
        $query = http_build_query([
            'page' => $request->page ?? 1,
            'limit' => 12,
            'search' => $request->search,
            'category' => $request->category
        ]);

        $response = Http::withToken($token)->get("{$this->baseUrl}?{$query}");
        $json = $response->json();
        
        $books = $json['data']['books'] ?? [];
        $pagination = $json['pagination'] ?? null;

        $categories = [
            "fiksi","nonfiksi","sains","teknologi",
            "sejarah","biografi","agama","anak","komik","lainnya"
        ];

        return view('books.index', compact('books', 'pagination', 'categories'));
    }

    public function show($id)
    {
        $token = session('token');
        $response = Http::withToken($token)->get("{$this->baseUrl}/{$id}");
        
        if (!$response->successful()) {
            return redirect('/books')->with('error', 'Buku tidak ditemukan.');
        }

        $book = $response->json()['data']['book'] ?? null;
        
        // Fetch reviews
        $reviewRes = Http::get("https://library-api-lime.vercel.app/api/reviews?bookId={$id}&limit=10");
        $reviews = $reviewRes->json()['data']['reviews'] ?? [];

        return view('books.show', compact('book', 'reviews'));
    }

    public function create()
    {
        $categories = [
            "fiksi","nonfiksi","sains","teknologi",
            "sejarah","biografi","agama","anak","komik","lainnya"
        ];
        return view('books.form', compact('categories'));
    }

    public function store(Request $request)
    {
        $payload = $request->except('_token');
        if (empty($payload['publishYear'])) unset($payload['publishYear']);
        else $payload['publishYear'] = (int)$payload['publishYear'];

        if (empty($payload['pages'])) unset($payload['pages']);
        else $payload['pages'] = (int)$payload['pages'];

        $payload['totalCopies'] = (int)$payload['totalCopies'];

        $response = Http::withToken(session('token'))->post($this->baseUrl, $payload);
        $result = $response->json();

        if ($response->successful()) {
            return redirect('/books')->with('success', 'Buku berhasil ditambahkan.');
        }
        return back()->withInput()->with('error', $result['message'] ?? 'Gagal menambahkan buku.');
    }

    public function edit($id)
    {
        $response = Http::withToken(session('token'))->get("{$this->baseUrl}/{$id}");
        $book = $response->json()['data']['book'] ?? null;
        
        if (!$book) return redirect('/books')->with('error', 'Buku tidak ditemukan.');

        $categories = [
            "fiksi","nonfiksi","sains","teknologi",
            "sejarah","biografi","agama","anak","komik","lainnya"
        ];
        return view('books.form', compact('book', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $payload = $request->except('_token');
        if (empty($payload['publishYear'])) unset($payload['publishYear']);
        else $payload['publishYear'] = (int)$payload['publishYear'];

        if (empty($payload['pages'])) unset($payload['pages']);
        else $payload['pages'] = (int)$payload['pages'];

        $payload['totalCopies'] = (int)$payload['totalCopies'];
        $payload['availableCopies'] = (int)($payload['availableCopies'] ?? $payload['totalCopies']);

        $response = Http::withToken(session('token'))->put("{$this->baseUrl}/{$id}", $payload);
        $result = $response->json();

        if ($response->successful()) {
            return redirect("/books")->with('success', 'Buku berhasil diperbarui.');
        }
        return back()->withInput()->with('error', $result['message'] ?? 'Gagal memperbarui buku.');
    }

    public function destroy($id)
    {
        $response = Http::withToken(session('token'))->delete("{$this->baseUrl}/{$id}");
        $result = $response->json();

        if ($response->successful()) {
            return back()->with('success', 'Buku berhasil dihapus.');
        }
        return back()->with('error', $result['message'] ?? 'Gagal menghapus buku.');
    }
}