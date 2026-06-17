<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    public function chat(Request $request)
    {
        $message = $request->input('message');

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('HF_API_KEY'),
        ])->post('https://api-inference.huggingface.co/models/google/flan-t5-large', [
            'inputs' => $message,
        ]);

        return response()->json($response->json());
    }
}
