<x-app-layout>

    {{-- 1. العنوان: يظهر "Comments on [Post Title]" --}}
    @section('title', 'Comments on: ' . ($post->title_en ?? 'Post') . ' - ToSpace')

    {{-- 2. وسوم الـ SEO والـ Social Media --}}
    @push('meta')
        @php
            $title = 'Discussion: ' . ($post->title_en ?? 'Post');
            $description = 'Join the conversation on ToSpace: ' . Str::limit(strip_tags($post->description_en), 130);

            // جلب صورة المنشور لتعرض في المشاركات
            $imagePath = optional($post->images->first())->path ?? $post->post_image;
            $imageUrl = $imagePath ? asset('storage/posts/' . $imagePath) : asset('img/posts/ToSpace-Logo.png');
        @endphp

        <meta name="description" content="{{ $description }}">

        {{-- هامة جداً: تخبر جوجل أن الصفحة الأساسية هي صفحة المنشور --}}
        <link rel="canonical" href="{{ route('posttt.show', $post) }}">

        {{-- اختياري: إذا كنت لا تريد أن تظهر صفحة التعليقات وحدها في بحث جوجل --}}
        <meta name="robots" content="noindex, follow">

        {{-- Open Graph --}}
        <meta property="og:title" content="{{ $title }}">
        <meta property="og:description" content="{{ $description }}">
        <meta property="og:image" content="{{ $imageUrl }}">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:type" content="website">

        {{-- Twitter --}}
        <meta name="twitter:card" content="summary">
        <meta name="twitter:title" content="{{ $title }}">
        <meta name="twitter:description" content="{{ $description }}">
        <meta name="twitter:image" content="{{ $imageUrl }}">
    @endpush

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Comments
        </h2>
    </x-slot>

    <div class="container mx-auto px-7 py-6">

        <h1 class="text-2xl font-bold mb-4">Comments for: {{ $post->title_en }}</h1>

        <!-- إضافة تعليق جديد -->
        @auth
            @if ($post->canAcceptCommentsFrom(auth()->user()))
                <form id="new-comment-form" data-post-id="{{ $post->id }}"
                    class="mb-6 flex gap-3 bg-gray-50 dark:bg-zinc-900/50 border border-gray-200 dark:border-zinc-800 rounded-2xl p-2 items-center transition-all focus-within:border-purple-500/50 focus-within:ring-1 focus-within:ring-purple-500/20">

                    @csrf

                    {{-- صورة المستخدم الصغيرة تعطي لمسة شخصية --}}
                    <img src="{{ asset('storage/avatars/' . auth()->user()->profile_image) }}"
                        class="w-10 h-10 rounded-xl object-cover border border-gray-200 dark:border-zinc-700">

                    <input type="text" name="comment_en" placeholder="Share your thoughts..."
                        class="flex-1 bg-transparent border-none focus:ring-0 focus:outline-none text-sm py-2 text-gray-700 dark:text-gray-200 placeholder:text-gray-400">

                    <button type="submit"
                        class="group flex items-center justify-center gap-2 px-5 py-2.5 bg-black dark:bg-white dark:text-black text-white rounded-xl text-sm font-semibold hover:bg-purple-600 dark:hover:bg-purple-500 dark:hover:text-white active:scale-95 transition-all duration-200">
                        <span>Send</span>
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-4 h-4 group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                        </svg>
                    </button>
                </form>
            @endif
        @endauth

        <!-- قائمة التعليقات -->
        <div id="comments-container">
            @livewire('post-comments', ['postId' => $post->id])
        </div>


    </div>









    <script>
        document.addEventListener('click', async function(e) {
            const btn = e.target.closest('.like-btn'); // دعم أي عنصر داخل الزر
            if (!btn) return;

            const form = btn.closest('.like-form');
            if (!form) return;

            const likeCount = form.querySelector('.like-count');
            const heartIcon = btn.querySelector('i');
            const type = form.dataset.type;
            const id = form.dataset.id;
            const token = form.querySelector('input[name="_token"]').value;

            try {
                btn.disabled = true; // تعطيل مؤقت

                const response = await fetch(`/like/${type}/${id}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });

                const data = await response.json();

                if (data.liked) {
                    heartIcon.classList.remove('text-gray-400');
                    heartIcon.classList.add('text-red-500');

                    // تشغيل أنيميشن النبضة
                    heartIcon.classList.add('heart-beat');
                    setTimeout(() => heartIcon.classList.remove('heart-beat'), 700);
                } else {
                    heartIcon.classList.remove('text-red-500');
                    heartIcon.classList.add('text-gray-400');
                }

                likeCount.textContent = data.count;

            } catch (err) {
                console.error(err);
            } finally {
                btn.disabled = false;
            }
        });
    </script>




    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

            // ------------------------------
            // إضافة تعليق جديد
            // ------------------------------
            const newCommentForm = document.getElementById('new-comment-form');
            if (newCommentForm) {
                newCommentForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const postId = this.dataset.postId;
                    const input = this.querySelector('input[name="comment_en"]');
                    const text = input.value.trim();
                    if (!text) return;

                    fetch(`/posts/${postId}/comments`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                comment_en: text
                            })
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                const container = document.getElementById('comments-container');
                                container.insertAdjacentHTML('afterbegin', data
                                    .html); // نضيف التعليق الجديد
                                bindLikeEvents();
                                input.value = '';
                            } else {
                                alert(data.error || 'Error adding comment');
                            }
                        })
                        .catch(err => console.error(err));
                });
            }

            // ------------------------------
            // إرسال reply
            // ------------------------------
            document.querySelectorAll('form[id^="reply-form-"]').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const parentId = this.dataset.parentId;
                    const input = this.querySelector('input[name="comment_en"]');
                    const text = input.value.trim();
                    if (!text) return;

                    fetch(`/comments/${parentId}/reply`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                comment_en: text,
                                parent_id: parentId
                            })
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                // أضف الرد تحت الـ parent comment
                                const parentDiv = document.getElementById('comment-' +
                                    parentId);
                                let repliesContainer = parentDiv.querySelector(
                                    '.replies-container');
                                if (!repliesContainer) {
                                    repliesContainer = document.createElement('div');
                                    repliesContainer.classList.add('ml-10', 'mt-2', 'border-l',
                                        'pl-4', 'replies-container');
                                    parentDiv.appendChild(repliesContainer);
                                }
                                repliesContainer.insertAdjacentHTML('beforeend', data.html);
                                input.value = '';
                                this.classList.add('hidden'); // إخفاء الفورم بعد الإرسال
                            } else {
                                alert(data.error || 'Error adding reply');
                            }
                        })
                        .catch(err => console.error(err));
                });
            });

            // ------------------------------
            // Edit comment / reply
            // ------------------------------

            document.addEventListener('submit', function(e) {
                const form = e.target;

                // if not edit-form ignore it
                if (!form.matches('form[id^="edit-form"]')) return;

                e.preventDefault();

                let commentId = form.id.replace('edit-form-', '');

                // معالجة reply
                if (commentId.startsWith("reply-")) {
                    commentId = commentId.replace("reply-", "");
                }

                const input = form.querySelector('input[name="comment_en"]');
                const text = input.value.trim();
                if (!text) return;

                fetch(`/comments/${commentId}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            comment_en: text
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            const textElem =
                                document.getElementById('comment-text-' + commentId) ||
                                document.getElementById('reply-text-' + commentId);

                            if (textElem) textElem.textContent = text;

                            form.classList.add('hidden');
                            if (textElem) textElem.classList.remove('hidden');

                        } else {
                            alert(data.error || 'Error updating comment');
                        }
                    })
                    .catch(err => console.error(err));
            });


            // ------------------------------
            // Delete comment / reply
            // ------------------------------
            window.deleteComment = function(commentId) {
                if (!confirm('Are you sure you want to delete this comment?')) return;

                fetch(`/comments/${commentId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {

                            // حذف تعليق رئيسي
                            let elem = document.getElementById('comment-' + commentId);

                            // إذا لم يكن تعليق → نجرب أن يكون رد
                            if (!elem) {
                                elem = document.getElementById('reply-' + commentId);
                            }

                            if (elem) elem.remove();
                        }
                    })
                    .catch(err => console.error(err));
            };

        });










        window.openEditForm = function(id) {
            const form = document.getElementById('edit-form-' + id) || document.getElementById('edit-form-reply-' + id);
            const text = document.getElementById('comment-text-' + id) || document.getElementById('reply-text-' + id);

            if (!form || !text) return;

            if (form.classList.contains('hidden')) {
                // إظهار الفورم وإخفاء النص
                form.classList.remove('hidden');
                text.classList.add('hidden');
            } else {
                // إخفاء الفورم وإظهار النص
                form.classList.add('hidden');
                text.classList.remove('hidden');
            }
        };


        window.toggleReplyForm = function(commentId) {
            const form = document.getElementById('reply-form-' + commentId);
            if (form) form.classList.toggle('hidden');
        };

        window.toggleOptions = function(id) {
            const menu = document.getElementById('options-reply-' + id);
            if (menu) menu.classList.toggle('hidden');
        };



        window.toggleOptions = function(id) {
            // حاول العثور على القائمة إما comment أو reply
            let menu = document.getElementById('options-' + id) || document.getElementById('options-reply-' + id);
            if (!menu) return;

            if (menu.classList.contains('hidden')) {
                // إظهار القائمة مع animation
                menu.classList.remove('hidden');
                setTimeout(() => {
                    menu.classList.remove('scale-95', 'opacity-0');
                    menu.classList.add('scale-100', 'opacity-100');
                }, 10);
            } else {
                // إخفاء القائمة مع animation
                menu.classList.remove('scale-100', 'opacity-100');
                menu.classList.add('scale-95', 'opacity-0');
                setTimeout(() => {
                    menu.classList.add('hidden');
                }, 200);
            }
        };




        window.openEditReplyForm = function(id) {

            const text = document.getElementById('reply-text-' + id);
            const form = document.getElementById('edit-form-reply-' + id);

            if (!form || !text) {
                console.log("Form or Text not found for reply id:", id);
                return;
            }

            // toggel
            const isHidden = form.classList.contains('hidden');

            if (isHidden) {
                text.classList.add('hidden');
                form.classList.remove('hidden');
            } else {
                form.classList.add('hidden');
                text.classList.remove('hidden');
            }
        };












        document.addEventListener("DOMContentLoaded", function() {

            document.addEventListener("click", async function(e) {

                // --- زر عرض الردود
                if (e.target.classList.contains("view-replies-btn")) {

                    const btn = e.target;
                    const commentId = btn.dataset.commentId;

                    btn.classList.add("hidden");
                    loadReplies(commentId, 0);
                }

                // --- زر تحميل المزيد
                if (e.target.classList.contains("load-more-replies-btn")) {

                    const btn = e.target;
                    const commentId = btn.dataset.commentId;
                    const container = document.getElementById("replies-container-" + commentId);

                    const currentCount = container.children.length;
                    loadReplies(commentId, currentCount);
                }

                // --- زر إخفاء الردود
                if (e.target.classList.contains("hide-replies-btn")) {

                    const btn = e.target;
                    const commentId = btn.dataset.commentId;

                    const container = document.getElementById("replies-container-" + commentId);

                    hideRepliesAnimated(container); // ← الأنيميشن هنا

                    const viewBtn = document.querySelector(
                        `.view-replies-btn[data-comment-id="${commentId}"]`);
                    viewBtn.classList.remove("hidden");

                    const loadMoreBtn = document.getElementById("load-more-replies-" + commentId);
                    if (loadMoreBtn) loadMoreBtn.classList.add("hidden");

                    btn.classList.add("hidden");
                }

            });

            // -------------------------------------
            // تحميل الردود
            // -------------------------------------
            async function loadReplies(commentId, offset) {

                const container = document.getElementById("replies-container-" + commentId);
                const loadMoreBtn = document.getElementById("load-more-replies-" + commentId);
                const hideBtn = document.getElementById("hide-replies-" + commentId);

                const res = await fetch(`/comments/${commentId}/replies?offset=${offset}`);
                const data = await res.json();

                if (data.success) {

                    container.insertAdjacentHTML("beforeend", data.html);

                    showRepliesAnimated(container); // ← الأنيميشن هنا

                    if (data.hasMore) {
                        loadMoreBtn.classList.remove("hidden");
                    } else {
                        loadMoreBtn.classList.add("hidden");
                    }

                    hideBtn.classList.remove("hidden");

                    bindLikeEvents();
                }
            }


        });


        // -------------------------------------------------
        // ✨ دوال الأنيميشن
        // -------------------------------------------------
        function showRepliesAnimated(container) {

            // اجعل العنصر ظاهر لكن مغلق (الحالة الابتدائية للأنيميشن)
            container.classList.remove("hidden");
            container.classList.add("opacity-0", "max-h-0");
            container.classList.remove("opacity-100", "max-h-[800px]");

            // بعد لحظة صغيرة (للسماح للمتصفح بتطبيق الحالة الأولية)
            setTimeout(() => {
                container.classList.remove("opacity-0", "max-h-0");
                container.classList.add("opacity-100", "max-h-[800px]");
            }, 10);
        }


        function hideRepliesAnimated(container) {
            container.classList.remove("opacity-100", "max-h-[800px]");
            container.classList.add("opacity-0", "max-h-0");

            setTimeout(() => {
                container.classList.add("hidden");
                container.innerHTML = "";
            }, 300);
        }
    </script>





</x-app-layout>
