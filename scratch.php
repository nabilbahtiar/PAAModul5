<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$response = Illuminate\Support\Facades\Http::post('https://library-api-lime.vercel.app/api/auth/login', [
    'email' => 'admin@example.com',
    'password' => 'KasihSayangAdmin'
]);
$token = $response->json()['data']['accessToken'] ?? '';

// Get a book ID
$booksRes = Illuminate\Support\Facades\Http::withToken($token)->get('https://library-api-lime.vercel.app/api/books?limit=1');
$bookId = $booksRes->json()['data']['books'][0]['_id'] ?? '';
echo "BookId: $bookId\n";

// Test get reviews for a specific book
$r = Illuminate\Support\Facades\Http::withToken($token)->get("https://library-api-lime.vercel.app/api/reviews?bookId={$bookId}");
echo "Reviews by bookId - Status: " . $r->status() . "\n";
echo json_encode($r->json(), JSON_PRETTY_PRINT) . "\n";

// Test get all reviews endpoint
$r2 = Illuminate\Support\Facades\Http::withToken($token)->get('https://library-api-lime.vercel.app/api/reviews');
echo "\nAll reviews - Status: " . $r2->status() . "\n";
$first = $r2->json();
echo "Keys: " . json_encode(array_keys($first)) . "\n";
echo "Data keys: " . json_encode(array_keys($first['data'] ?? [])) . "\n";
$reviews = $first['data']['reviews'] ?? [];
if (!empty($reviews)) {
    echo "First review keys: " . json_encode(array_keys($reviews[0])) . "\n";
    echo "First review: " . json_encode($reviews[0], JSON_PRETTY_PRINT) . "\n";
}
