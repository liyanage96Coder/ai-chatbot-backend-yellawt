<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Document;
use App\Models\ChatHistory;

class ChatController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'question' => 'required|string'
        ]);

        $details = Document::find($request->client_id);
        $organizationDetails = $details->organization_details ?? 'No organization details found.';
        $context = "Organization Details: " . $organizationDetails;

        // Ask GPT
         $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('GROQ_AI'),
                'Content-Type' => 'application/json',
            ])->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => 'llama3-70b-8192',
                'messages' => [
                    ['role' => 'system', 'content' => 'Answer only from the provided info.'],
                    ['role' => 'user', 'content' => "Context:\n$context\n\nQuestion: {$request->question}"],
                ],
                'max_tokens' => 1024,
                'temperature' => 0.7,
            ]);

        $data = $response->json();

        if (!isset($data['choices'][0]['message']['content'])) {
            return response()->json(['error' => 'Failed to get answer from OpenAI API'], 500);
        }

        $answer = $data['choices'][0]['message']['content'];

         ChatHistory::create([
        'client_id' => $request->client_id,
        'question' => $request->question,
        'answer' => $answer,
        ]);

        return response()->json(['answer' => $answer]);
    }
}
