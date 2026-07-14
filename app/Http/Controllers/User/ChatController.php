<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Order;
use App\Events\NewMessageSent;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function history(Request $request)
    {
        $latestOrder = Order::where('user_id', auth()->id())
            ->latest()
            ->first();

        if (!$latestOrder) {
            return view('user.chat', ['order' => null, 'messages' => collect()]);
        }

        $orderId = $request->query('order_id', $latestOrder->id);

        $order = Order::with(['vendor.user', 'vendor.category', 'user'])
            ->where('user_id', auth()->id())
            ->findOrFail($orderId);

        Message::where('order_id', $orderId)
            ->where('receiver_id', auth()->id())
            ->update(['is_read' => true]);

        $messages = Message::with('sender')
            ->where('order_id', $orderId)
            ->orderBy('created_at')
            ->get();

        return view('user.chat', compact('order', 'messages'));
    }

    public function index($orderId)
    {
        $order = Order::with(['vendor.user', 'vendor.category', 'user'])
            ->where('user_id', auth()->id())
            ->findOrFail($orderId);

        // Mark vendor messages as read
        Message::where('order_id', $orderId)
            ->where('receiver_id', auth()->id())
            ->update(['is_read' => true]);

        $messages = Message::with('sender')
            ->where('order_id', $orderId)
            ->orderBy('created_at')
            ->get();

        return view('user.chat', compact('order', 'messages'));
    }

    public function send(Request $request, $orderId)
    {
        $request->validate(['message' => 'required|string|max:1000']);

        $order = Order::with('vendor')
            ->where('user_id', auth()->id())
            ->findOrFail($orderId);

        $message = Message::create([
            'order_id'    => $order->id,
            'sender_id'   => auth()->id(),
            'receiver_id' => $order->vendor->user_id,
            'message'     => $request->message,
            'is_read'     => false,
        ]);

        $message->load('sender');

        try {
            event(new NewMessageSent($message));
        } catch(\Exception $e) {
            \Log::error('Chat event error: ' . $e->getMessage());
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success'     => true,
                'id'          => $message->id,
                'message'     => $message->message,
                'sender_id'   => $message->sender_id,
                'sender_name' => $message->sender->name,
                'created_at'  => $message->created_at->format('h:i A'),
            ]);
        }

        return back();
    }
}
