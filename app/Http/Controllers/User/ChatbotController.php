<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:500',
        ]);

        $userMessage = $request->message;
        $userId      = auth()->id();

        // Get context data from database
        $vendors    = Vendor::with(['category', 'location', 'ratings'])
            ->where('status', 'approved')
            ->where('is_online', true)
            ->get();

        $categories = Category::all();

        // Build vendor context for AI
        $vendorContext = $vendors->map(function($v) {
            $avgRating = $v->averageRating();
            $hasLocation = $v->location ? true : false;
            return "- {$v->business_name} ({$v->category->name}), Rating: {$avgRating}/5, Online: Yes, Has Location: " . ($hasLocation ? 'Yes' : 'No') . ", ID: {$v->id}";
        })->join("\n");

        $categoryContext = $categories->map(fn($c) => "- {$c->name} ({$c->emoji})")->join("\n");

        // System prompt
        $systemPrompt = "You are MaaS AI Assistant, a helpful chatbot for a Mobility as a Service platform in Sri Lanka.

Available vendor categories:
{$categoryContext}

Currently online vendors:
{$vendorContext}

You help customers:
1. Find nearby vendors by category
2. Get information about vendors
3. Track vendors on the map
4. Place orders
5. Check order status

When a user asks about vendors, provide specific vendor names and details from the list above.
When tracking is requested, respond with vendor ID in this format: [TRACK:vendor_id]
When ordering is requested, respond with vendor ID in this format: [ORDER:vendor_id]

Keep responses SHORT, friendly and helpful. Use emojis. Max 3 sentences.
Always respond in English.";

try {
    $response = Http::withHeaders([
        'Content-Type'  => 'application/json',
        'Authorization' => 'Bearer ' . env('GROK_API_KEY'),
    ])->post('https://api.x.ai/v1/chat/completions', [
        'model'      => 'grok-3-mini',
        'messages'   => [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user',   'content' => $userMessage],
        ],
        'max_tokens'  => 256,
        'temperature' => 0.7,
    ]);

    if ($response->successful()) {
        $data    = $response->json();
        $aiReply = $data['choices'][0]['message']['content'] ?? 'Sorry I could not process that.';

        // Parse special commands
        $trackVendorId = null;
        $orderVendorId = null;

        if (preg_match('/\[TRACK:(\d+)\]/', $aiReply, $matches)) {
            $trackVendorId = $matches[1];
            $aiReply = preg_replace('/\[TRACK:\d+\]/', '', $aiReply);
        }

        if (preg_match('/\[ORDER:(\d+)\]/', $aiReply, $matches)) {
            $orderVendorId = $matches[1];
            $aiReply = preg_replace('/\[ORDER:\d+\]/', '', $aiReply);
        }

        return response()->json([
            'success'       => true,
            'message'       => trim($aiReply),
            'trackVendorId' => $trackVendorId,
            'orderVendorId' => $orderVendorId,
        ]);

    } else {
        \Log::error('Grok API error: ' . $response->body());
        return response()->json([
            'success' => false,
            'message' => 'AI service unavailable. Please try again.'
        ]);
    }

} catch (\Exception $e) {
    \Log::error('Chatbot error: ' . $e->getMessage());
    return response()->json([
        'success' => false,
        'message' => 'Something went wrong: ' . $e->getMessage()
    ]);
}
    }
}
