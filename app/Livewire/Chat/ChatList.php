<?php

namespace App\Livewire\Chat;

use App\Models\Conversation;
use Livewire\Component;

class ChatList extends Component
{
    public $selectedConversation;
    public $query;
    public $conversations = [];

protected $listeners = ['refreshChatList' => 'refreshConversations'];


public function refreshConversations()
{
    $this->conversations = auth()->user()
        ->conversations()
        ->with(['messages' => fn($q) => $q->latest()])
        ->latest('updated_at')
        ->get();
}



    public function mount()
    {
        $this->refreshConversations();
    }

  

    public function render()
    {
        return view('livewire.chat.chatlist', [
            'conversations' => $this->conversations,
        ]);
    }
}


  

