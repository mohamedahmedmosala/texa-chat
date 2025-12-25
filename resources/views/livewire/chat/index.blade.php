<div class="fixed inset-0 lg:inset-x-2 lg:top-16 m-auto flex h-full lg:h-[90%] bg-white rounded-t-xl shadow-lg overflow-hidden">

    <!-- Chat List -->
    <div class="relative w-full md:w-[320px] xl:w-[400px] border-r overflow-y-auto bg-white">
        <livewire:chat.chat-list 
            :selectedConversation="$selectedConversation ?? null" 
            :query="$query ?? null" />
    </div>

    <!-- Placeholder / Chat Box -->
    <div class="hidden md:flex flex-1 items-center justify-center border-l bg-gray-50">
        <div class="text-center px-4">
            <h4 class="font-semibold text-lg text-gray-700">Choose a conversation to start chatting</h4>
            <p class="text-gray-400 mt-2">Select a user from the left to begin messaging.</p>
        </div>
    </div>

</div>
