

<x-app-layout>

    {{-- 1. العنوان --}}
    @section('title', 'About and Privacy Policy - ToSpace')

    {{-- 2. وسوم الـ SEO والـ Social Media --}}
    @push('meta')
        <meta name="description" content="Learn more about ToSpace and our privacy policy.">
        <meta property="og:title" content="About and Privacy Policy - ToSpace">
        <meta property="og:image" content="{{ asset('img\posts\ToSpace -Logo.png') }}">
        <meta property="og:type" content="website">
        @push('meta')
        @endpush

        <x-slot name="header">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                About ToSpace
            </h2>
        </x-slot>




        <div
            class="min-h-screen bg-gradient-to-b from-gray-50 via-white to-gray-100 dark:from-gray-900 dark:via-gray-950 dark:to-black text-gray-800 dark:text-gray-200 p-10 md:p-20">

            <!-- مقدمة -->
            <section class="text-center mb-20" data-aos="fade-down">
                <h1 class="text-5xl font-extrabold mb-4 text-black dark:text-gray-400">🌍 About ToSpace</h1>
                <p class="text-xl text-gray-600 dark:text-gray-400 max-w-3xl mx-auto">
                    A universe for dreamers, explorers, and adventurers — where curiosity meets connection.
                </p>
            </section>

            <!-- عن المنصة -->
            <section
                class="max-w-4xl mx-auto mb-16 bg-white dark:bg-gray-800 rounded-3xl shadow-xl p-10 space-y-6 border border-gray-200 dark:border-gray-700"
                data-aos="fade-right">
                <h2 class="text-3xl font-bold text-pink-600 dark:text-pink-400">🌌 About the Platform</h2>
                <p class="leading-relaxed text-lg">
                    ToSpace is a global community for explorers, adventurers, and dreamers.
                    Whether you travel the world, ride through nature, or look up to the stars — this is your space.
                </p>
                <p class="leading-relaxed text-lg">
                    We bring together travelers, bikers, nature lovers, and space enthusiasts who share one passion:
                    discovery.
                    From breathtaking destinations on Earth to the mysteries of the universe, ToSpace is where curiosity
                    meets connection.
                </p>
                <p class="leading-relaxed text-lg font-semibold text-blue-600 dark:text-blue-400">
                    Join, share your adventures, and be inspired by the world and beyond. 🌠
                </p>
            </section>

            <!-- السياسات -->
            <section
                class="max-w-4xl mx-auto mb-16 bg-white dark:bg-gray-800 rounded-3xl shadow-xl p-10 border border-gray-200 dark:border-gray-700"
                data-aos="fade-left">
                <h2 class="text-3xl font-bold text-blue-600 dark:text-blue-400 mb-6">⚖️ Platform Policies</h2>
                <ul class="space-y-4 text-lg leading-relaxed list-inside">
                    <li>🚫 <span class="font-semibold text-red-500">No Hate or Discrimination</span> — Racism, bullying, or
                        offensive behavior is strictly prohibited.</li>
                    <li>🌍 <span class="font-semibold text-green-500">No Politics or Religion</span> — ToSpace is a space
                        for exploration, not division.</li>
                    <li>🛰️ <span class="font-semibold text-purple-500">Stay True to Our Theme</span> — Content should
                        relate to travel, adventure, space, nature, or biking.</li>
                    <li>✅ <span class="font-semibold text-blue-500">Respect Privacy</span> — Never share others’ private
                        information without permission.</li>
                    <li>✨ <span class="font-semibold text-yellow-500">Be Authentic</span> — Share real experiences and
                        original content only.</li>
                </ul>
                <p class="mt-6 text-lg italic text-gray-600 dark:text-gray-400">
                    By joining ToSpace, you agree to keep our space positive, respectful, and full of wonder. 🌠
                </p>
            </section>

            <!-- المهمة -->
            <section
                class="max-w-4xl mx-auto mb-16 bg-white dark:bg-gray-800 rounded-3xl shadow-xl p-10 space-y-6 border border-gray-200 dark:border-gray-700"
                data-aos="fade-up">
                <h2 class="text-3xl font-bold text-pink-600 dark:text-pink-400">🚀 Our Mission</h2>
                <p class="leading-relaxed text-lg">
                    Our mission is to connect dreamers, travelers, and explorers in one inspiring community.
                    We believe the world — and the universe — are meant to be explored.
                </p>
                <p class="leading-relaxed text-lg font-semibold text-blue-600 dark:text-blue-400">
                    Together, we explore. Together, we inspire. 💫
                </p>
            </section>

            <!-- الهوية -->
            <section
                class="max-w-4xl mx-auto bg-white dark:bg-gray-800 rounded-3xl shadow-xl p-10 space-y-6 border border-gray-200 dark:border-gray-700"
                data-aos="zoom-in-up">
                <h2 class="text-3xl font-bold text-green-600 dark:text-green-400">🌌 Our Identity</h2>
                <p class="leading-relaxed text-lg">
                    Life is about exploring — the world, the stars, and the stories that connect us.
                    Our platform is inspired by space, travel, and adventure, built for people who love to discover new
                    places.
                </p>
                <p class="leading-relaxed text-lg">
                    ToSpace is not about politics, religion, or negativity — it’s built for positivity, creativity, and
                    curiosity.
                </p>
                <p class="leading-relaxed text-lg font-semibold text-pink-600 dark:text-pink-400">
                    Our community thrives on respect, inspiration, and exploration. 🌍✨
                </p>
            </section>

            <!-- تذييل -->
            <footer class="mt-20 text-center text-gray-500 dark:text-gray-400" data-aos="fade-up">
                <p>© 2025 ToSpace — Explore. Connect. Inspire.</p>
            </footer>

        </div>

        <!-- مكتبة الأنيميشن -->
        <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
        <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
        <script>
            AOS.init({
                duration: 1000,
                once: true,
                offset: 100,
            });
        </script>





    </x-app-layout>
