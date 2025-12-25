<div class="flex flex-col h-full w-full bg-gray-50 dark:bg-gray-900">

    <!-- Header -->
    <header class="sticky top-0 z-10 bg-white/90 dark:bg-gray-800/90 backdrop-blur-md border-b shadow-sm flex items-center gap-3 px-4 py-2">
        <x-avatar src="https://i.pravatar.cc/100?u" class="w-10 h-10 rounded-full ring-2 ring-blue-500"/>
        <h6 class="font-semibold truncate text-gray-800 dark:text-gray-200">{{ $selectedConversation->getReceiver()->email }}</h6>
    </header>

    <!-- Messages -->
    <main id="chat-messages" class="flex-1 p-4 flex flex-col gap-3 overflow-y-auto">
        @foreach ($messages as $key => $item)
            @php $isMe = $item->sender_id === auth()->id(); @endphp
            <div class="flex w-full {{ $isMe ? 'justify-end' : 'justify-start' }}">
                <div class="flex items-end gap-2 max-w-[70%] {{ $isMe ? 'flex-row-reverse' : '' }}">
                    <x-avatar class="{{ $isMe ? 'hidden' : '' }}" />
                    <div class="rounded-xl p-3 text-sm md:text-base break-words shadow-sm
                        {{ $isMe ? 'bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-br-none' : 'bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded-bl-none border border-gray-200 dark:border-gray-600' }}">
                        <p>{{ $item->body }}</p>
                        <div class="flex justify-end items-center gap-2 mt-1 text-xs {{ $isMe ? 'text-white/80' : 'text-gray-500 dark:text-gray-400' }}">
                            {{ $item->created_at->format('g:i a') }}
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
        <div id="bottom-anchor"></div>
    </main>

    <!-- Footer / Input -->
    <footer class="bg-white dark:bg-gray-800 border-t p-3 flex-shrink-0">
        <form wire:submit.prevent="send" class="flex items-center gap-2">
            <input wire:model="body" type="text" placeholder="Write your message..." maxlength="1700"
                class="flex-1 px-4 py-2 rounded-full border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-400 shadow-sm transition"/>
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-5 py-2 rounded-full shadow-md transition">Send</button>
        </form>
    </footer>

</div>
