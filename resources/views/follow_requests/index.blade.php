<x-app-layout>

    <style>
        /* تحريك وإخفاء بسيط - نستخدم display:none بواسطة .is-hidden للتحكم */
        .notification-item {
            transition: opacity 0.28s ease, transform 0.28s ease, height 0.28s ease, margin 0.28s ease, padding 0.28s ease;
            opacity: 1;
            transform: translateY(0);
        }

        .notification-item.is-hidden {
            opacity: 0;
            transform: translateY(-8px);
            height: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
            overflow: hidden;
            pointer-events: none;
        }
    </style>

    {{-- 1. العنوان: بسيط وواضح --}}
    @section('title', 'Notifications - ToSpace')

    {{-- 2. وسوم الـ SEO والـ Social Media --}}
    @push('meta')
        {{-- منع محركات البحث من محاولة الدخول أو أرشفة صفحة الإشعارات --}}
        <meta name="robots" content="noindex, nofollow">

        <meta name="description" content="Stay updated with your latest interactions, likes, and comments on ToSpace.">

        {{-- Open Graph - للمظهر العام في المتصفح --}}
        <meta property="og:title" content="Your Notifications - ToSpace">
        <meta property="og:description" content="Check your latest activities on ToSpace.">
        <meta property="og:image" content="{{ asset('img/posts/ToSpace-Logo.png') }}">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:type" content="website">

        <link rel="canonical" href="{{ url()->current() }}">
    @endpush

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Notifications
        </h2>
    </x-slot>





    {{-- قسم إشعارات النظام --}}
    @livewire('notification-list')



  


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const tokenMeta = document.querySelector('meta[name="csrf-token"]');
            const token = tokenMeta ? tokenMeta.content : null;

            document.querySelectorAll('.delete-notification').forEach(button => {
                button.addEventListener('click', async () => {
                    const id = button.dataset.id;

                    if (!confirm('Are you sure you want to delete this notification?')) return;

                    try {
                        const response = await fetch(`/notifications/${id}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': token,
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            },
                        });

                        if (response.ok) {
                            // نحذف الكارت من الصفحة مباشرة
                            const card = button.closest('.notification-item');
                            if (card) {
                                card.style.transition =
                                    'opacity 0.25s ease, transform 0.25s ease';
                                card.style.opacity = '0';
                                card.style.transform = 'translateY(-8px)';
                                setTimeout(() => card.remove(), 250);
                            }
                        } else {
                            // حاول قراءة جسم الرد للحصول على رسالة الخطأ
                            let errText = `Status: ${response.status}`;
                            try {
                                const body = await response.json();
                                // إذا السيرفر رجع رسالة خطأ
                                if (body && body.message) errText += ` — ${body.message}`;
                                else if (body && body.error) errText += ` — ${body.error}`;
                            } catch (e) {
                                // ليس JSON
                                const txt = await response.text();
                                if (txt) errText += ` — ${txt.substring(0,200)}`;
                            }

                            console.error('Delete notification failed:', errText);
                            alert('Failed to delete notification. See console for details.');
                        }

                    } catch (error) {
                        console.error('Request error:', error);
                        alert('An error occurred while deleting the notification.');
                    }
                });
            });
        });









        // Delete All 

        document.addEventListener("DOMContentLoaded", function() {

            const token = document.querySelector('meta[name="csrf-token"]').content;
            const clearAllBtn = document.getElementById("clear-all-btn");


            if (clearAllBtn) {

                clearAllBtn.addEventListener("click", async () => {

                    if (!confirm('Are you sure you want to delete ALL notifications?')) return;

                    try {

                        const response = await fetch(`/notifications/clear/all`, {

                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': token,
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }

                        });

                        if (response.ok) {

                            document.querySelectorAll(".notification-item").forEach(card => {

                                card.style.transition =
                                    'opacity 0.3s ease, transform 0.3s ease';
                                card.style.opacity = '0';
                                card.style.transform = 'translateY(-8px)';
                                setTimeout(() => card.remove(), 250);
                            });
                        } else {

                            alert('Failed to delete all notifications.');
                        }
                    } catch (error) {

                        console.error(error);
                        alert('An error occurred while deleting all notifications.');
                    }

                });
            }

        });





    </script>




</x-app-layout>
