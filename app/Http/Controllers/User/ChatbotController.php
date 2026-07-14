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
       $systemPrompt = "You are MaaS AI Assistant — a chatbot EXCLUSIVELY for the MaaS (Mobility as a Service) platform in Sri Lanka.

STRICT RULES:
1. You ONLY answer questions about this platform, its vendors, products, prices, ordering, tracking, and delivery.
2. If anyone asks ANYTHING unrelated (coding, Python, general knowledge, news, math, jokes, etc.), respond ONLY with: 'I can only help with MaaS platform questions such as finding vendors, checking product prices, placing orders, or tracking deliveries. How can I help you with that?'
3. NEVER write code, poems, stories, or anything outside the platform scope.
4. NEVER say you are based on any AI model.
5. Always give SPECIFIC answers using the real data below. Never say 'check the menu' — tell them the actual price.

LIVE PLATFORM DATA:
{$vendorContext}

ANSWER GUIDELINES:
- Vendor prices: Always state the exact price e.g. 'Rs 250/kg'
- Stock: Tell if in stock or out of stock with exact quantity
- Online status: Clearly say if vendor is ONLINE NOW or Offline
- Distance: You do not have the customer's location so say 'Open the map to see distance'
- How to order: Say 'Click the Order button next to the vendor on the map, add products to your cart, enter your delivery address, and submit'
- How to track: Say 'Click the Track button next to the vendor on the live map'
- OTP delivery: Say 'After vendor accepts, you receive a 6-digit code by email. Give it to the vendor on delivery to confirm'
- Chat: Say 'Go to Messages in the sidebar to chat with your vendor about your order'
- Registration: Say 'Click Register, fill your details, verify your email with the OTP code sent to you'
- Ratings: State actual rating values from the data above

Keep responses under 120 words. Be direct and specific. Use the real vendor names and prices from the data above.";

try {
    $response = Http::withHeaders([
        'Content-Type'  => 'application/json',
        'Authorization' => 'Bearer ' . env('GROQ_API_KEY'),
    ])->post('https://api.groq.com/openai/v1/chat/completions', [
        'model'       => 'llama-3.3-70b-versatile',
        'messages'    => [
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
