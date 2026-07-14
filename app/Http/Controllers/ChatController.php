<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate(['message' => 'required|string|max:500']);

        // Build system context from live database
        $vendors = \App\Models\Vendor::with(['category', 'products' => function($q) {
            $q->where('is_available', true);
        }, 'location'])
        ->where('status', 'approved')
        ->get();

        $vendorContext = '';
        foreach ($vendors as $vendor) {
            $isOnline = $vendor->is_online ? 'ONLINE NOW' : 'Offline';
            $vendorContext .= "\n- {$vendor->business_name} ({$vendor->category->name}) [{$isOnline}]";
            if ($vendor->phone) $vendorContext .= " | Phone: {$vendor->phone}";
            if ($vendor->location) $vendorContext .= " | Location: lat {$vendor->location->lat}, lng {$vendor->location->lng}";
            if ($vendor->products->count() > 0) {
                $vendorContext .= "\n  Products:";
                foreach ($vendor->products as $product) {
                    $stock = $product->stock_quantity > 0 ? "{$product->stock_quantity} {$product->unit} in stock" : "Out of stock";
                    $vendorContext .= "\n    * {$product->name} — Rs {$product->price}/{$product->unit} ({$stock})";
                    if ($product->note) $vendorContext .= " | Note: {$product->note}";
                }
            }
        }

        $systemPrompt = "You are MaaS AI Assistant — a helpful chatbot for the Mobility as a Service platform in Sri Lanka. You ONLY answer questions related to this platform and its vendors. If someone asks something unrelated (general knowledge, coding, politics, etc.), politely redirect them to ask about vendors, products, or the MaaS platform.

CURRENT PLATFORM DATA (live from database):
{$vendorContext}

You can help users with:
- Finding vendors by category (fish, vegetables, bakery, ice cream, garbage collection)
- Product prices and availability
- Which vendors are currently online
- How to place an order
- How to track a vendor
- How to use the chat system
- General platform navigation

Always be friendly, concise, and helpful. If a vendor is ONLINE NOW, mention that they are currently active. Format prices as Rs [amount]/[unit]. Keep responses under 150 words.";

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('GROQ_API_KEY'),
                'Content-Type'  => 'application/json',
            ])->post('https://api.groq.com/openai/v1/chat/completions', [
                'model'       => 'llama3-8b-8192',
                'messages'    => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user',   'content' => $request->message],
                ],
                'max_tokens'  => 200,
                'temperature' => 0.7,
            ]);

            if ($response->successful()) {
                $data    = $response->json();
                $message = $data['choices'][0]['message']['content'] ?? 'Sorry, I could not process that.';

                // Find if a vendor was mentioned — for quick action buttons
                $trackVendorId = null;
                $orderVendorId = null;
                foreach ($vendors as $vendor) {
                    if (stripos($message, $vendor->business_name) !== false) {
                        $trackVendorId = $vendor->id;
                        $orderVendorId = $vendor->id;
                        break;
                    }
                }

                return response()->json([
                    'success'       => true,
                    'message'       => $message,
                    'trackVendorId' => $trackVendorId,
                    'orderVendorId' => $orderVendorId,
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Sorry, I am having trouble connecting right now. Please try again!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Connection error. Please try again shortly.'
            ]);
        }
    }
}
