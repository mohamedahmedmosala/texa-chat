<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Title -->
        <h2 class="text-center text-4xl font-extrabold text-gray-900 mb-12">
            Users
        </h2>

        <!-- Users Grid -->
        <div class="grid sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

            @foreach ($users as $key => $user)
            <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-shadow p-6">

                <div class="flex flex-col items-center pb-6">

                    <!-- User Avatar -->
                    <img src="https://i.pravatar.cc/100?u={{ $key }}" 
                         alt="image" 
                         class="w-24 h-24 mb-4 rounded-full shadow-md">

                    <!-- User Info -->
                    <h5 class="text-xl font-medium text-gray-900 mb-1">
                        {{$user->name}}
                    </h5>
                    <span class="text-sm text-gray-500">
                        {{$user->email}}
                    </span>

                    <!-- Action Buttons -->
                    <div class="flex flex-col gap-3 md:flex-row md:gap-4 mt-4">

                        <button class="border border-blue-600 text-blue-600 px-4 py-2 rounded-md hover:bg-blue-50 transition">
                            Add Friend
                        </button>

                        <button wire:click="message({{$user->id}})" 
                                class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                            Message
                        </button>

                    </div>

                </div>

            </div>
            @endforeach

        </div>
    </div>
</div>
