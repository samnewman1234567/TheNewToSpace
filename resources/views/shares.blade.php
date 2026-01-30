<x-app-layout>


    <style>
        .pro {
            border-radius: 50%;
            height: 80px;
        }

        /* .like-icon {
            transition: transform 0.5s ease, color 0.3s ease;
        } */

        @keyframes heartbeat {
            0% {
                transform: scale(1);
            }

            20% {
                transform: scale(1.5);
            }

            40% {
                transform: scale(1.2);
            }

            60% {
                transform: scale(1.4);
            }

            100% {
                transform: scale(1);
            }
        }

        .heart-beat {
            animation: heartbeat 0.7s ease;
        }
    </style>



    {{-- 1. العنوان: نستخدم كلمات بحثية قوية مثل Trending و Top --}}
    @section('title', 'Trending Reposts & Shared Stories - ToSpace')

    {{-- 2. وسوم الـ SEO --}}
    @push('meta')
        @php
            $description =
                'Discover the most shared and trending posts on ToSpace. Join the conversation and see what the community is talking about right now.';
        @endphp

        <meta name="description" content="{{ $description }}">

        {{-- لمنع التضارب مع الصفحة الرئيسية، نخبر جوجل أن هذه صفحة مستقلة للاكتشاف --}}
        <link rel="canonical" href="{{ url()->current() }}">

        {{-- وسوم التواصل الاجتماعي --}}
        <meta property="og:title" content="Trending Reposts - ToSpace">
        <meta property="og:description" content="{{ $description }}">
        <meta property="og:image" content="{{ asset('img/posts/ToSpace-Logo.png') }}">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:type" content="website">

        {{-- تحسين الزحف (Crawl Efficiency) --}}
        <meta name="robots" content="noindex, follow">
    @endpush


    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Shares
        </h2>
    </x-slot>










    {{-- رسالة توضيحية للمستخدم عند البحث --}}
    @if (request()->has('query') && request('query') != '')
        <div class="bg-blue-50 p-4 mt-5 rounded-lg mb-6 max-w-4xl flex m-auto justify-around items-center">
            <h2 class="text-lg font-semibold text-blue-800">
                <i class="fa-solid fa-magnifying-glass mr-2"></i>
                Results for: <span class="italic">"{{ request('query') }}"</span>
            </h2>
            <a href="{{ url()->current() }}" class="text-sm text-blue-600 hover:underline">
                <i class="fa-solid fa-broom"></i> Clear & Show All
            </a>
        </div>
    @endif

    {{-- 🧾 نتائج البحث --}}
    <div class="mt-6 space-y-4">

    </div>





    @livewire('share-list')










    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>


    <script>
        new Swiper(".mySwiper", {
            loop: true,
            pagination: {
                el: ".swiper-pagination",
                clickable: true
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev"
            },
        });
    </script>












    <script>
        //  shares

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








        document.addEventListener('DOMContentLoaded', function() {
            // التأكد من أن المستخدم مسجل دخول (اختياري حسب تصميمك)
            const isAuthenticated = document.querySelector('meta[name="csrf-token"]') !== null;
            if (!isAuthenticated) return;

            let viewedPosts = new Set();

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        let postId = entry.target.dataset.postid;
                        let shareId = entry.target.dataset.sharedid ||
                            null; // تأكد من تسمية data-sharedid في الـ Blade

                        // تكوين مفتاح فريد لمنع إرسال نفس المنشور مرتين في نفس الجلسة
                        let uniqueKey = postId + (shareId ? '-' + shareId : '');

                        if (!viewedPosts.has(uniqueKey)) {
                            // ننتظر ثانية واحدة للتأكد من أن المستخدم يقرأ وليس مجرد تمرير سريع
                            setTimeout(() => {
                                // إعادة الفحص بعد ثانية: هل لا يزال المنشور أمام المستخدم؟
                                if (entry.isIntersecting) {
                                    sendView(postId, shareId);
                                    viewedPosts.add(uniqueKey);

                                    // بمجرد تسجيل المشاهدة، يمكننا التوقف عن مراقبة هذا العنصر لتوفير الأداء
                                    observer.unobserve(entry.target);
                                }
                            }, 1000);
                        }
                    }
                });
            }, {
                threshold: 0.5
            });

            // وظيفة لبدء مراقبة المنشورات (تعمل عند التحميل وعند جلب منشورات AJAX)
            function observeNewPosts() {
                document.querySelectorAll('.post-card:not([data-observed])').forEach(post => {
                    observer.observe(post);
                    post.setAttribute('data-observed', 'true'); // علامة لكي لا نراقب العنصر مرتين
                });
            }

            // تشغيل المراقبة لأول مرة
            observeNewPosts();

            // إذا كنت تستخدم Infinite Scroll، قم باستدعاء observeNewPosts() 
            // داخل دالة النجاح (Success) الخاصة بطلب الـ AJAX الذي يجلب المنشورات.
            window.observeNewPosts = observeNewPosts;
        });

        function sendView(postId, shareId) {
            fetch('/posts/record-view', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    post_id: postId,
                    share_id: shareId
                })
            }).catch(err => console.error('Error recording view:', err));
        }
    </script>







</x-app-layout>
