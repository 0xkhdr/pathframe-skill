<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\JsonResponse;

class GuestController
{
    public function store(): JsonResponse
    {
        $token = rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
        $guest = Guest::create(['token_hash' => hash('sha256', $token)]);

        return response()->json([
            'data' => [
                'id' => $guest->id,
                'token' => $token,
            ],
        ], 201);
    }
}
