<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class WebRTCSignal
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $signal;
    public $senderId;
    public $receiverId;

    /**
     * Create a new event instance.
     */
    public function __construct($signal, $receiverId, $senderId)
    {
        $this->senderId = $senderId;
        $this->signal = $signal;
        $this->receiverId = $receiverId;
        //
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new \Illuminate\Broadcasting\Channel('webrtc' . $this->receiverId),
        ];
    }

    public function broadcastWith()
    {
        return [
            'sender_id' => $this->senderId,
            'signal' => $this->signal
        ];
    }
}
