<!DOCTYPE html>




<x-app-layout>




    {{-- 1. العنوان: يظهر اسم المستخدم ليعرف أين هو --}}
    @section('title', 'My Saved Posts - ToSpace')

    {{-- 2. وسوم الـ SEO والـ Social Media --}}
    @push('meta')
        {{-- الأهم هنا: منع جوجل من أرشفة هذه الصفحة لأنها خاصة --}}
        <meta name="robots" content="noindex, nofollow">

        <meta name="description" content="Access and manage your personal collection of saved stories and posts on ToSpace.">

        {{-- Open Graph (في حال قام المستخدم بنسخ الرابط وإرساله لنفسه في رسالة) --}}
        <meta property="og:title" content="My Saved Collection - ToSpace">
        <meta property="og:description" content="Your private list of saved posts on ToSpace.">
        <meta property="og:image" content="{{ asset('img/posts/ToSpace-Logo.png') }}">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:type" content="website">

        {{-- منع التكرار --}}
        <link rel="canonical" href="{{ url()->current() }}">
    @endpush

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Saved
        </h2>
    </x-slot>










    <div class="max-w-4xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-6">Saved Posts</h1>

        @livewire('saved-posts', ['userId' => auth()->id()])

    </div>





    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>






    <script>
        // share
        document.addEventListener('DOMContentLoaded', () => {
            // 1. تعريف الثوابت الأساسية
            const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const postsContainer = document.getElementById('posts-container');

            // 2. دالة تشغيل الصوت (منظمة أكثر)
            function playSound(action) {
                const audioPath = action === 'shared' ? '/Music/share.mp3' : '/Music/unshare.mp3';
                const audio = new Audio(audioPath);
                audio.volume = 0.3;
                audio.play().catch(e => console.log("Audio play blocked or failed"));
            }

            // 3. دالة معالجة الطلب (Logic)

            async function handleShareClick(btn) {
                const container = btn.closest('.share-container');
                if (!container) return;

                const postId = container.dataset.postId;
                // نأخذ الأكشن الحالي من الزر مباشرة
                const currentAction = btn.dataset.action;

                try {
                    btn.disabled = true;

                    const res = await fetch(`/share/${postId}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': CSRF_TOKEN,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            action: currentAction
                        }) // نرسل الأكشن الحالي
                    });

                    const data = await res.json();

                    // التبديل بناءً على ما يرجعه السيرفر (status) لضمان الدقة
                    if (data.status === 'shared') {
                        btn.dataset.action = 'unshare';
                        btn.classList.remove('text-black');
                        btn.classList.add('text-red-500');
                        btn.innerHTML = '<i class="fa-solid fa-ban"></i> <span>Unshare</span>';
                    } else {
                        // هنا حالة التراجع (Unshared)
                        btn.dataset.action = 'share';
                        btn.classList.remove('text-red-500');
                        btn.classList.add('text-black');
                        btn.innerHTML = '<i class="fa-solid fa-share"></i> <span>Share</span>';
                    }

                    // تحديث العداد
                    const counter = container.querySelector('[data-share-count]');
                    if (counter) counter.textContent = data.share_count;

                    playSound(data.status);

                } catch (err) {
                    console.error("Error during share toggle:", err);
                } finally {
                    btn.disabled = false;
                }
            }

            // 4. الربط باستخدام Event Delegation
            // نربطه بـ postsContainer لضمان عمله مع منشورات الـ Infinite Scroll
            if (postsContainer) {
                postsContainer.addEventListener('click', (e) => {
                    const btn = e.target.closest('.share-btn');
                    if (btn) {
                        e.preventDefault();
                        handleShareClick(btn);
                    }
                });
            }
        });

        // Saved

        document.addEventListener("click", async (e) => {
            // التحقق من أن العنصر الذي تم النقر عليه هو زر الحفظ أو بداخل زر الحفظ
            const btn = e.target.closest('.save-btn');
            if (!btn) return;

            const csrf = document.querySelector('meta[name="csrf-token"]').content;
            const postId = btn.dataset.postId;
            const icon = btn.querySelector('i');
            const text = btn.querySelector('span');
            const url = btn.dataset.url;

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (data.saved) {
                    icon.classList.remove('fa-regular', 'text-gray-400');
                    icon.classList.add('fa-solid', 'text-black', 'scale-110');
                    if (text) text.textContent = "Saved";
                } else {
                    icon.classList.remove('fa-solid', 'text-black', 'scale-110');
                    icon.classList.add('fa-regular', 'text-gray-400');
                    if (text) text.textContent = "Save";
                }
            } catch (error) {
                console.error('Error saving post:', error);
            }
        });








        // Follow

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






        // Likes

        document.querySelectorAll('.like-form').forEach(form => {
            const button = form.querySelector('.like-btn');
            const likeCount = form.querySelector('.like-count');
            const heartIcon = button.querySelector('i');

            button.addEventListener('click', function() {
                const type = form.dataset.type;
                const id = form.dataset.id;
                const token = form.querySelector('input[name="_token"]').value;

                fetch(`/like/${type}/${id}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': token,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.liked) {
                            heartIcon.classList.remove('text-gray-400');
                            heartIcon.classList.add('text-red-500');

                            // نبضة أكبر وأطول ❤️
                            heartIcon.classList.add('scale-150');
                            setTimeout(() => {
                                heartIcon.classList.remove('scale-150');
                            }, 500); // نفس المدة اللي في transition

                        } else {
                            heartIcon.classList.remove('text-red-500');
                            heartIcon.classList.add('text-gray-400');
                        }
                        likeCount.textContent = data.count;
                    })
                    .catch(err => console.error(err));
            });
        });





        function copyPostLink(button, url) {
            // نسخ النص إلى الحافظة
            navigator.clipboard.writeText(url).then(() => {
                // العثور على عنصر الإشعار داخل الزر المضغطوط
                const statusBadge = button.querySelector('.copy-status');

                // إظهار الإشعار
                statusBadge.classList.remove('hidden');

                // تغيير لون الزر مؤقتاً ليعطي انطباع بالنجاح
                button.classList.add('bg-green-100', 'text-green-600');

                // إخفاء الإشعار وإعادة اللون الأصلي بعد 2 ثانية
                setTimeout(() => {
                    statusBadge.classList.add('hidden');
                    button.classList.remove('bg-green-100', 'text-green-600');
                }, 2000);
            }).catch(err => {
                console.error('فشل النسخ: ', err);
            });
        }
    </script>



</x-app-layout>
