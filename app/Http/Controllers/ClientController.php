<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class ClientController extends Controller
{
    public function sendOrder()
    {
        $response = Http::post('http://127.0.0.1:8000/api/order', [
            'produto' => 'Monitor',
            'quantidade' => 2
        ]);

        return $response->json();
    }
}
