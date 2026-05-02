<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ApiService
{
    private $baseUrl = 'https://library-api-lime.vercel.app/api';

    public function post($endpoint, $data = [], $token = null)
    {
        return Http::withToken($token)
            ->post($this->baseUrl . $endpoint, $data)
            ->json();
    }

    public function get($endpoint, $token = null)
    {
        return Http::withToken($token)
            ->get($this->baseUrl . $endpoint)
            ->json();
    }
}