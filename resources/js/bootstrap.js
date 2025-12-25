import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    forceTLS: true,
});

// Channel عام لمشاهدة الرسائل
Echo.channel('chat')
    .listen('MessageSent', (e) => {
        console.log('Received message: ', e.message);
        addMessageToUI(e.message); // لازم تعمل دالة لتحديث UI
    });

// إشعارات خاصة للمستخدم
if (window.userId) {
    window.Echo.private(`users.${window.userId}`)
        .notification((notification) => {
            console.log("🔔 إشعار جديد:", notification);
        });
}
