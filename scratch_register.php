<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$email = 'test_phone_' . time() . '@example.com';
$response = Illuminate\Support\Facades\Http::post('https://library-api-lime.vercel.app/api/auth/register', [
    'name' => 'Test Phone',
    'email' => $email,
    'password' => 'password123',
    'phone' => '08123456789'
]);

echo "Status: " . $response->status() . "\n";
echo "Response: " . json_encode($response->json(), JSON_PRETTY_PRINT) . "\n";
