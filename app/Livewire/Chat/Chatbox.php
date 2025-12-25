<?php

namespace App\Livewire\Chat;

use Livewire\Livewire;

use App\Models\Message;
use Livewire\Component;
use App\Livewire\Chat\ChatList;
use App\Notifications\MessageSent;

class Chatbox extends Component
{
    public $selectedConversation;
    public $body;
    public $messages = [];




    public function mount()
    {
        $this->loadMessages();
    }

    public function loadMessages()
    {
        if ($this->selectedConversation) {
            $this->messages = Message::where('conversation_id', $this->selectedConversation->id)->get()->all();
        }
    }

    public function send()
    {
        $this->validate([
            'body' => 'required|string|max:1700',
        ]);

        $message = Message::create([
            'conversation_id' => $this->selectedConversation->id,
            'sender_id' => auth()->id(),
            'receiver_id' => $this->selectedConversation->getReceiver()->id,
            'body' => $this->body,
        ]);

        $this->reset('body');


        // تحديث الرسائل بعد الإرسال
        $this->messages[] = $message;
        $this->dispatch('scroll-to-bottom');
        $this->selectedConversation->updated_at = now();
        $this->dispatch('refreshChatList');

        $this->selectedConversation->save();



        $this->selectedConversation->getReceiver()
            ->notify(new MessageSent(
                auth()->user(),
                $message,
                $this->selectedConversation,
                $this->selectedConversation->getReceiver()->id
            ));
    }

    public function render()
    {
        return view('livewire.chat.chatbox');
    }
}
