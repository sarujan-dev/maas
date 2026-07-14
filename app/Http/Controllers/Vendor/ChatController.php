<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Order;
use App\Events\NewMessageSent;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function history(Request $request)
    {
        $vendor = auth()->user()->vendor;
        if (!$vendor) {
            return redirect()->route('vendor.profile.create');
        }

        $latestOrder = Order::where('vendor_id', $vendor->id)
            ->latest()
            ->first();

        if (!$latestOrder) {
            return view('vendor.chat', ['order' => null, 'messages' => collect()]);
        }

        $orderId = $request->query('order_id', $latestOrder->id);

        $order = Order::with(['user', 'vendor'])
            ->where('vendor_id', $vendor->id)
            ->findOrFail($orderId);

        Message::where('order_id', $orderId)
            ->where('receiver_id', auth()->id())
            ->update(['is_read' => true]);

        $messages = Message::with('sender')
            ->where('order_id', $orderId)
            ->orderBy('created_at')
            ->get();

        return view('vendor.chat', compact('order', 'messages'));
    }

    public function index($orderId)
    {
        $vendor = auth()->user()->vendor;

        $order = Order::with(['user', 'vendor'])
            ->where('vendor_id', $vendor->id)
            ->findOrFail($orderId);

        // Mark customer messages as read
        Message::where('order_id', $orderId)
            ->where('receiver_id', auth()->id())
            ->update(['is_read' => true]);

        $messages = Message::with('sender')
            ->where('order_id', $orderId)
            ->orderBy('created_at')
            ->get();

        return view('vendor.chat', compact('order', 'messages'));
    }

    public function send(Request $request, $orderId)
    {
        $request->validate(['message' => 'required|string|max:1000']);

        $vendor = auth()->user()->vendor;
        $order  = Order::where('vendor_id', $vendor->id)->findOrFail($orderId);

        $message = Message::create([
            'order_id'    => $order->id,
            'sender_id'   => auth()->id(),
            'receiver_id' => $order->user_id,
            'message'     => $request->message,
            'is_read'     => false,
        ]);

        $message->load('sender');
        event(new NewMessageSent($message));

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
