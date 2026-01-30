<x-app-layout>


    <style>
        .bio-text {
            font-family: 'Noto Color Emoji', 'Segoe UI Emoji', 'Arial', sans-serif;
        }

        /* تصغير حجم الأسهم */
        .swiper-button-next,
        .swiper-button-prev {
            width: 25px;
            /* العرض */
            height: 25px;
            /* الطول */
        }

        /* تصغير حجم الأيقونة نفسها */
        .swiper-button-next::after,
        .swiper-button-prev::after {
            font-size: 18px;
            /* الحجم */
            font-weight: bold;
            color: white;
            /* اللون */
        }

        /* ممكن تضيف خلفية شفافة ناعمة */
        .swiper-button-next,
        .swiper-button-prev {
            background: rgba(0, 0, 0, 0.4);
            border-radius: 50%;
        }

        .swiper-button-next,
        .swiper-button-prev {
            visibility: visible;
        }

        .swiper-pagination {
            margin-top: 30px;
        }


        /* منع تحديد الصور أو النصوص داخل السلايدر عند النقر السريع */
        .swiper {
            -webkit-user-select: none;
            /* Safari */
            -ms-user-select: none;
            /* IE 10+ */
            user-select: none;
            /* Standard syntax */
        }

        /* التأكد من أن الصور نفسها لا يتم سحبها أو تحديدها */
        .swiper-slide img {
            -webkit-user-drag: none;
            user-select: none;
            pointer-events: none;
            /* يمنع الزر الأيمن للفأرة من محاولة سحب الصورة */
        }

        /* استثناء الأزرار لتظل قابلة للنقر ولكن دون تظليل أزرق */
        .swiper-button-next,
        .swiper-button-prev {
            outline: none !important;
            -webkit-tap-highlight-color: transparent;
            /* يمنع الوميض الأزرق في الموبايل */
        }




        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.6s ease-out forwards;
        }
    </style>

    {{-- 1. العنوان: سيظهر في جوجل كـ (اسم المستخدم - ToSpace) --}}
    @section('title', $user->name . ' (@' . $user->username . ') - ToSpace')

    {{-- 2. وسوم الـ SEO والـ Social Media --}}
    @push('meta')
        {{-- الوصف: يظهر في نتائج بحث جوجل --}}
        <meta name="description"
            content="Explore {{ $user->name }}'s profile on ToSpace. View posts, followers, and space adventures.">

        {{-- Open Graph (للفيس بوك وواتساب) --}}
        <meta property="og:title" content="{{ $user->name }} (@{{ $user -> username }}) on ToSpace">
        <meta property="og:description" content="Check out my profile and posts on ToSpace. Join our community!">
        <meta property="og:image" content="{{ $user->profile_image_url }}"> {{-- صورة البروفايل هي التي ستظهر عند مشاركة الرابط --}}
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:type" content="profile">

        {{-- Twitter Card --}}
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $user->name }} (@{{ $user -> username }})">
        <meta name="twitter:image" content="{{ $user->profile_image_url }}">
        <meta name="robots" content="index, follow">
    @endpush

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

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





    @if (session('success'))
        <div id="successToast"
            class="fixed top-5 right-5 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3 animate-fade-in-down z-50">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span>{{ session('success') }}</span>
            <button onclick="document.getElementById('successToast').remove()"
                class="ml-3 text-white font-bold">✕</button>
        </div>

        <style>
            @keyframes fade-in-down {
                from {
                    opacity: 0;
                    transform: translateY(-20px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .animate-fade-in-down {
                animation: fade-in-down 0.4s ease-out;
            }
        </style>

        <script>
            // ⏳ اختفاء تلقائي بعد 3 ثوانٍ
            setTimeout(() => {
                const toast = document.getElementById('successToast');
                if (toast) toast.remove();
            }, 3000);
        </script>
    @endif






    @if ($user->is_private && !auth()->user()?->isFollowing($user->id) && auth()->id() !== $user->id)


        <div class="flex flex-col items-center justify-center text-center mt-10 min-h-[60vh] animate-fade-in">
            <div
                class="bg-gray-50 border border-gray-200 rounded-2xl p-8 shadow-lg max-w-md w-full transform transition duration-500 hover:scale-[1.02]">
                <div class="bg-gray-200 rounded-full p-4 mb-4 mx-auto w-fit">
                    <i class="fa-solid fa-lock text-gray-600 text-3xl"></i>
                </div>
                <h2 class="text-xl font-semibold text-gray-800 mb-2">This Account is Private</h2>
                <p class="text-gray-500 text-sm leading-relaxed mb-4">
                    Follow this user to see their posts and shared content.
                </p>

                <div class="flex flex-col gap-5">



                    <div class="block m-auto">
                        <!-- صورة البروفايل -->
                        <img src="{{ $user->profile_image_url }}" alt="Profile Image"
                            class="rounded-full object-cover w-40 h-40 sm:w-40 sm:h-40 cursor-pointer border-4 border-white shadow-md transition-transform hover:scale-105"
                            onclick="openModalP(this.src)">

                        <!-- المودال -->
                        <div id="profileModal"
                            class="fixed inset-0 hidden items-center justify-center z-50 backdrop-blur-md bg-black/40 opacity-0 scale-95 transition-all duration-300"
                            role="dialog" aria-modal="true" aria-hidden="true" onclick="overlayClick(event)">

                            <!-- زر الإغلاق -->
                            <button aria-label="Close profile image"
                                class="absolute top-5 right-8 text-white text-3xl cursor-pointer focus:outline-none z-50 hover:scale-110 transition-transform"
                                onclick="closeModalP()">
                                &times;
                            </button>

                            <!-- الصورة داخل المودال -->
                            <img id="modalImage"
                                class="w-72 h-72 sm:w-96 sm:h-96 object-cover rounded-full border-4 border-white shadow-2xl opacity-0 scale-90 transition-all duration-300 pointer-events-none" />
                        </div>
                    </div>

                    <div class="">
                        <p class="text-black text-lg">{{ $user->name }}</p>
                        <p class="text-gray-600 mb-2">{{ $user->username }}</p>
                    </div>


                    @if (auth()->id() !== $user->id)
                        @php
                            $isFollowing = auth()->user()->isFollowing($user->id);
                            $isPending = auth()->user()->hasPendingRequest($user->id);
                        @endphp

                        <button
                            class="follow-btn px-3 py-2 rounded-full text-xs font-bold transition-all
                {{ $isFollowing ? 'bg-gray-300 text-black' : ($isPending ? 'bg-yellow-400 text-black' : 'bg-black text-white') }}"
                            data-user-id="{{ $user->id }}" data-follow-url="{{ url('/follow/' . $user->id) }}"
                            data-unfollow-url="{{ url('/unfollow/' . $user->id) }}"
                            data-cancel-url="{{ url('/follow-requests/' . $user->id . '/cancel') }}"
                            data-following="{{ $isFollowing ? 'true' : 'false' }}"
                            data-request-pending="{{ $isPending ? 'true' : 'false' }}"
                            data-is-private="{{ $user->is_private ? 'true' : 'false' }}">
                            {{ $isFollowing ? 'Unfollow' : ($isPending ? 'Request Sent' : 'Follow') }}
                        </button>
                    @endif



                </div>

            </div>
        </div>
    @else
        @livewire('profile-posts', ['userId' => $user->id])
    @endif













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


    {{-- profile picture js  --}}
    <script>
        function openModalP(src) {
            const modal = document.getElementById('profileModal');
            const img = document.getElementById('modalImage');

            img.src = src;
            modal.classList.remove('hidden');

            // لتفعيل الحركة بشكل سلس
            setTimeout(() => {
                modal.classList.remove('opacity-0', 'scale-95');
                modal.classList.add('opacity-100', 'scale-100');
                img.classList.remove('opacity-0', 'scale-90');
                img.classList.add('opacity-100', 'scale-100');
            }, 10);

            modal.classList.add('flex');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            document.addEventListener('keydown', escHandler);
        }

        function closeModalP() {
            const modal = document.getElementById('profileModal');
            const img = document.getElementById('modalImage');

            // حركة الإغلاق
            modal.classList.remove('opacity-100', 'scale-100');
            modal.classList.add('opacity-0', 'scale-95');
            img.classList.remove('opacity-100', 'scale-100');
            img.classList.add('opacity-0', 'scale-90');

            // بعد انتهاء الأنيميشن نخفي العنصر
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                modal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
                img.src = '';
            }, 300);

            document.removeEventListener('keydown', escHandler);
        }

        // إغلاق عند ضغط ESC
        function escHandler(e) {
            if (e.key === 'Escape') {
                closeModalP();
            }
        }

        // إغلاق عند النقر على الخلفية
        function overlayClick(e) {
            if (e.target.id === 'profileModal') {
                closeModalP();
            }
        }
    </script>


    {{-- bio profile js --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const bio = document.getElementById("userBio");
            const toggelBtn = document.getElementById("toggleBio");
            const maxLength = 150;

            const fullText = bio.textContent.trim();

            if (fullText.length > maxLength) {

                const shortText = fullText.substring(0, maxLength) + '...';
                bio.textContent = shortText;
                toggelBtn.classList.remove("hidden");

                let expanded = false;

                toggelBtn.addEventListener("click", function() {

                    expanded = !expanded;
                    bio.textContent = expanded ? fullText : shortText;
                    toggelBtn.textContent = expanded ? 'Show less' : 'Show more';

                });
            }

        });
    </script>






    <script>
        document.getElementById('youtube_input').addEventListener('input', function(e) {
            const url = e.target.value;
            const previewDiv = document.getElementById('video_preview');

            // Regex لاستخراج الـ ID
            const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|\&v=)([^#\&\?]*).*/;
            const match = url.match(regExp);

            if (match && match[2].length == 11) {
                const videoId = match[2];
                // إظهار منطقة المعاينة وحقن الفيديو
                previewDiv.innerHTML =
                    `<iframe class="w-full h-full" src="https://www.youtube.com/embed/${videoId}" frameborder="0" allowfullscreen></iframe>`;
                previewDiv.classList.remove('hidden');
            } else {
                // إخفاء المعاينة إذا كان الرابط غير صحيح أو فارغ
                previewDiv.classList.add('hidden');
                previewDiv.innerHTML = '';
            }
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










        // Block JS

        document.addEventListener("DOMContentLoaded", () => {

            const btn = document.getElementById("block-btn");
            // لو الزر مش موجود مثلا في صفحتك الشخصية 
            if (!btn) return;


            let isBlocked = btn.textContent.trim() === "Unblock";


            btn.addEventListener("click", async () => {

                const userId = btn.dataset.userId;

                try {
                    const response = await fetch(`/block/${userId}`, {

                        method: 'POST',
                        headers: {
                            "X-CSRF-TOKEN": "{{ csrf_token() }}",
                            "Accept": "application/json",
                        },
                    });

                    const data = await response.json();

                    // لو في خطا في السرفر
                    if (data.error) {
                        alert(data.error);

                        if (data.redirect_url) {
                            window.location.href = data.redirect_url;
                        }

                        return;
                    }

                    alert(data.message);


                    if (data.redirect_url) {
                        window.location.href = data.redirect_url;
                    }

                    isBlocked = !isBlocked;

                    if (isBlocked) {

                        btn.textContent = "Unblock";
                        btn.className =
                            "mt-2 px-4 py-1 text-sm rounded-lg transition-all duration-200 bg-red-500 text-white hover:bg-red-600";
                    } else {
                        btn.textContent = "Block";
                        btn.className =
                            "mt-2 px-4 py-1 text-sm rounded-lg transition-all duration-200 bg-gray-200 text-gray-800 hover:bg-gray-300";
                    }
                } catch (error) {

                    console.error("حدث خطأ:", error);
                    alert("حدث خطأ أثناء تنفيذ العملية");
                }
            });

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
                    btn.className = "follow-btn px-3 py-2 rounded-full bg-gray-300 text-black text-xs font-bold";
                } else if (pending) {
                    btn.textContent = "Request Sent";
                    btn.className = "follow-btn px-3 py-2 rounded-full bg-yellow-400 text-black text-xs font-bold";
                } else {
                    btn.textContent = "Follow";
                    btn.className = "follow-btn px-3 py-2 rounded-full bg-black text-white text-xs font-bold";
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









    <script>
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
