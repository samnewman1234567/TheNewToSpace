<x-app-layout>

    {{-- 1. العنوان: جذاب ويشجع على التفاعل --}}
    @section('title', 'Find & Connect with Explorers - ToSpace')

    {{-- 2. وسوم الـ SEO والـ Social Media --}}
    @push('meta')
        {{-- وصف غني بالكلمات المفتاحية (travelers, explorers, connect) --}}
        <meta name="description"
            content="Search for travelers, adventurers, and space enthusiasts. Connect with new friends and explorers from around the world on ToSpace.">

        {{-- السماح لجوجل بأرشفة هذه الصفحة لأنها "دليل مستخدمين" مفيد --}}
        <meta name="robots" content="index, follow">
        <link rel="canonical" href="{{ url()->current() }}">

        {{-- Open Graph - لتظهر بشكل مميز عند مشاركة رابط الصفحة --}}
        <meta property="og:title" content="Meet the Community - ToSpace">
        <meta property="og:description"
            content="Discover and follow interesting people on ToSpace. Join our global community of explorers.">
        <meta property="og:image" content="{{ asset('img/posts/ToSpace-Logo.png') }}">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:type" content="website">

        {{-- Twitter Card --}}
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="Find Explorers on ToSpace">
        <meta name="twitter:description" content="Search and connect with travelers and adventurers worldwide.">
    @endpush

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Users
        </h2>
    </x-slot>

    <style>
        .pro {
            border-radius: 50%;
            height: 80px;
        }
    </style>





    





    @livewire('user-list')









    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

            // 🧠 دالة تحديث شكل الزر (تعمل على أي زر يتم تمريره لها)
            function updateButtonStyle(btn, {
                following = false,
                pending = false
            }) {
                btn.setAttribute("data-following", following ? "true" : "false");
                btn.setAttribute("data-request-pending", pending ? "true" : "false");

                if (following) {
                    btn.textContent = "Unfollow";
                    btn.className = "follow-btn px-3 py-1 rounded-full bg-gray-300 text-black text-xs font-bold";
                } else if (pending) {
                    btn.textContent = "Request Sent";
                    btn.className = "follow-btn px-3 py-1 rounded-full bg-yellow-400 text-black text-xs font-bold";
                } else {
                    btn.textContent = "Follow";
                    btn.className = "follow-btn px-3 py-1 rounded-full bg-black text-white text-xs font-bold";
                }
            }

            // 🧠 استخدام Event Delegation للتعامل مع كل الأزرار حتى القادمة من AJAX
            document.addEventListener("click", async (e) => {
                const btn = e.target.closest('.follow-btn');
                if (!btn || btn.disabled) return;

                btn.disabled = true;

                const isFollowing = btn.getAttribute("data-following") === "true";
                const isPending = btn.getAttribute("data-request-pending") === "true";

                let url = btn.getAttribute("data-follow-url");
                let method = "POST";

                if (isFollowing) {
                    url = btn.getAttribute("data-unfollow-url");
                    method = "DELETE";
                } else if (isPending) {
                    url = btn.getAttribute("data-cancel-url");
                    method = "DELETE";
                }

                try {
                    const res = await fetch(url, {
                        method,
                        headers: {
                            "X-CSRF-TOKEN": csrfToken,
                            "Accept": "application/json",
                        },
                    });

                    const data = await res.json();

                    if (res.ok) {
                        // نحدث كل الأزرار التي تخص هذا المستخدم (في حال تكراره في الصفحة)
                        const allSameUserBtns = document.querySelectorAll(
                            `.follow-btn[data-user-id="${btn.dataset.userId}"]`);

                        allSameUserBtns.forEach(targetBtn => {
                            switch (data.status) {
                                case "followed":
                                    updateButtonStyle(targetBtn, {
                                        following: true,
                                        pending: false
                                    });
                                    break;
                                case "unfollowed":
                                case "request_cancelled":
                                    updateButtonStyle(targetBtn, {
                                        following: false,
                                        pending: false
                                    });
                                    break;
                                case "requested":
                                case "request_sent":
                                    updateButtonStyle(targetBtn, {
                                        following: false,
                                        pending: true
                                    });
                                    break;
                            }
                        });

                        // تحديث العداد (اختياري - يعمل فقط إذا كان العداد موجوداً في الصفحة)
                        const followersCountEl = document.getElementById("followers-count");
                        if (followersCountEl && data.followers_count !== undefined) {
                            followersCountEl.textContent = data.followers_count;
                        }
                    } else {
                        alert(data.message || "Something went wrong.");
                    }
                } catch (err) {
                    console.error("Network error:", err);
                } finally {
                    btn.disabled = false;
                }
            });
        });
    </script>














    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // $(document).ready(function() {
        //     let timeout = null;

        //     $('#search-input').on('input', function() {
        //         clearTimeout(timeout);
        //         let query = $(this).val();
        //         let locale = '{{ app()->getLocale() }}'; // الحصول على اللغة الحالية

        //         timeout = setTimeout(function() {
        //             $.ajax({
        //                 url: '/' + locale + '/users/search', // إضافة البادئة يدويًا
        //                 method: 'GET',
        //                 data: {
        //                     query: query
        //                 },
        //                 success: function(data) {
        //                     $('#users-container').html(data);
        //                 },
        //                 error: function(xhr, status, error) {
        //                     console.error('خطأ في طلب AJAX:', error);
        //                 }
        //             });
        //         }, 300);
        //     });
        // });
    </script>

    </script>


























</x-app-layout>
