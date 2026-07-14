<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewChatMessage implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;

    public function __construct(Message $message)
    {
        $this->message = $message;
    }

    public function broadcastOn()
    {
        return new Channel('chat.order.' . $this->message->order_id);
    }

    public function broadcastAs()
    {
        return 'new.message';
    }

    public function broadcastWith()
    {
        return [
            'id'          => $this->message->id,
            'order_id'    => $this->message->order_id,
            'sender_id'   => $this->message->sender_id,
            'sender_name' => $this->message->sender->name,
            'message'     => $this->message->message,
            'time'        => $this->message->created_at->format('h:i A'),
            'is_mine'     => false,
        ];
    }
}
