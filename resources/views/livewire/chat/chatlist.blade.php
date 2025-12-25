<div x-data="{type:'all',query:@entangle('query')}" 
     x-init="
        setTimeout(()=>{
            const conversationElement = document.getElementById('conversation-'+query);
            if(conversationElement) conversationElement.scrollIntoView({behavior:'smooth'});
        },200);
     "
     class="flex flex-col h-full overflow-hidden transition-all bg-white dark:bg-gray-900 rounded-lg shadow">

    <!-- Header -->
    <header class="sticky top-0 z-10 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 px-3 py-2 flex flex-col">
        <div class="flex justify-between items-center pb-2">
            <h5 class="font-extrabold text-2xl text-gray-900 dark:text-gray-100">Chats</h5>
            <button class="p-1 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-full transition">
                <svg class="w-7 h-7 text-gray-700 dark:text-gray-300" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M6 10.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5zm-2-3a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5zm-2-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5z"/>
                </svg>
            </button>
        </div>

        <!-- Filters -->
        <div x-data="{ type: 'all' }" class="mt-2 flex flex-col gap-1">
            <div class="flex gap-3">
                <button @click="type='all'"
                        :class="{'bg-blue-100 border-0 text-black': type=='all'}"
                        class="px-4 py-2 text-xs font-medium rounded-full border border-gray-300 dark:border-gray-600 transition">
                    All
                </button>
                <button @click="type='deleted'"
                        :class="{'bg-blue-100 border-0 text-black': type=='deleted'}"
                        class="px-4 py-2 text-xs font-medium rounded-full border border-gray-300 dark:border-gray-600 transition">
                    Deleted
                </button>
            </div>
            <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">Current type: <span x-text="type"></span></div>
        </div>
    </header>

    <!-- Main List -->
    <main class="overflow-y-auto grow relative p-2" style="contain:content">

        <ul class="grid gap-y-2 w-full">
            @if($conversations)
                @foreach($conversations as $key => $item)
                    @php
                        $isSelected = $item->id == ($selectedConversation?->id ?? null);
                        $receiver = $item->getReceiver();
                        $lastMessage = $item->messages?->last();
                    @endphp

                    <li id="conversation-{{$item->id}}" wire:key="{{$item->id}}"
                        class="flex gap-4 p-2 rounded-2xl cursor-pointer transition-colors duration-150
                               {{$isSelected ? 'bg-gray-100/70 dark:bg-gray-700/50' : 'hover:bg-gray-50 dark:hover:bg-gray-700/70'}}">

                        <!-- Avatar -->
                        <a href="#" class="shrink-0">
                            <x-avatar src="https://i.pravatar.cc/100?u={{ $key }}" class="w-10 h-10 rounded-full object-cover"/>
                        </a>

                        <!-- Conversation Info -->
                        <aside class="grid grid-cols-12 w-full">
                            <a href="{{route('chat',$item->id)}}" class="col-span-11 flex flex-col justify-between pb-2 border-b border-gray-200 dark:border-gray-700 truncate p-1">

                                <!-- Name & Date -->
                                <div class="flex justify-between items-center w-full">
                                    <h6 class="truncate font-medium text-gray-900 dark:text-gray-200">{{$receiver->name}}</h6>
                                    <small class="text-gray-500 dark:text-gray-400 text-xs">{{$lastMessage?->created_at?->shortAbsoluteDiffForHumans()}}</small>
                                </div>

                                <!-- Last Message & Unread -->
                                <div class="flex items-center gap-2 mt-1">
                                    @if($lastMessage?->sender_id == auth()->id())
                                        @if($item->isLastMessageReadByUser())
                                            <span class="text-blue-500">
                                                <!-- double tick icon -->
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2-all" viewBox="0 0 16 16">
                                                    <path d="M12.354 4.354a.5.5 0 0 0-.708-.708L5 10.293 1.854 7.146a.5.5 0 1 0-.708.708l3.5 3.5a.5.5 0 0 0 .708 0l7-7zm-4.208 7-.896-.897.707-.707.543.543 6.646-6.647a.5.5 0 0 1 .708.708l-7 7a.5.5 0 0 1-.708 0z"/>
                                                    <path d="m5.354 7.146.896.897-.707.707-.897-.896a.5.5 0 1 1 .708-.708z"/>
                                                </svg>
                                            </span>
                                        @else
                                            <!-- single tick -->
                                            <span class="text-gray-400">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2" viewBox="0 0 16 16">
                                                    <path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/>
                                                </svg>
                                            </span>
                                        @endif
                                    @endif

                                    <p class="truncate text-sm text-gray-700 dark:text-gray-300 grow">{{$lastMessage?->body ?? ' '}}</p>

                                    @if($item->unreadMessagesCount() > 0)
                                        <span class="bg-blue-500 text-white text-xs px-2 py-0.5 rounded-full font-semibold">
                                            {{$item->unreadMessagesCount()}}
                                        </span>
                                    @endif
                                </div>
                            </a>

                            <!-- Dropdown -->
                            <div class="col-span-1 flex items-center justify-center my-auto">
                                <x-dropdown align="right" width="48">
                                    <x-slot name="trigger">
                                        <button class="p-1 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-full transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-three-dots-vertical w-6 h-6 text-gray-700 dark:text-gray-300" viewBox="0 0 16 16">
                                                <path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/>
                                            </svg>
                                        </button>
                                    </x-slot>
                                    <x-slot name="content">
                                        <div class="w-full p-1">
                                            <button class="flex items-center gap-3 w-full px-4 py-2 text-left text-sm text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
                                                    <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                                                    <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/>
                                                </svg>
                                                View Profile
                                            </button>
                                            <button onclick="confirm('Are you sure?')||event.stopImmediatePropagation()"
                                                    wire:click="deleteByUser('')"
                                                    class="flex items-center gap-3 w-full px-4 py-2 text-left text-sm text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash-fill" viewBox="0 0 16 16">
                                                    <path d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1H2.5zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5zM8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5zm3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0z"/>
                                                </svg>
                                                Delete
                                            </button>
                                        </div>
                                    </x-slot>
                                </x-dropdown>
                            </div>

                        </aside>
                    </li>
                @endforeach
            @else
                <li class="text-center text-gray-400 dark:text-gray-500 p-5">No conversations found.</li>
            @endif
        </ul>

    </main>
    <script> window.userId = {{ auth()->id() }}; </script>
</div>
