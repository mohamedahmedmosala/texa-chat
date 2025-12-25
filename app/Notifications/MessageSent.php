<?php

namespace App\Notifications; // ✅ السطر المهم جدًا

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Broadcasting\PrivateChannel;

class MessageSent extends Notification implements ShouldBroadcastNow
{
    use Queueable;

    public $user;
    public $message;
    public $conversation;
    public $receiverId;

    public function __construct($user, $message, $conversation, $receiverId)
    {
        $this->user = $user;
        $this->message = $message;
        $this->conversation = $conversation;
        $this->receiverId = $receiverId;
    }

    public function via($notifiable)
    {
        return ['broadcast'];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'user' => $this->user,
            'conversation' => $this->conversation,
            'message' => $this->message,
        ]);
    }

    public function broadcastOn()
    {
        return new PrivateChannel('users.' . $this->receiverId);
    }
}
