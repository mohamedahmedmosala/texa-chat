import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    forceTLS: true,
});
window.Echo.private(`users.${window.userId}`)
    .listen('.Illuminate\\Notifications\\Events\\BroadcastNotificationCreated', (e) => {
        Livewire.dispatch('refreshMessages');
        Livewire.dispatch('refreshChatList');
    });
